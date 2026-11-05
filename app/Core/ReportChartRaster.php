<?php
declare(strict_types=1);
namespace App\Core;

/** Rasterizes only the small, bounded SVG vocabulary used by saved Hub charts. */
final class ReportChartRaster
{
    public static function png(string $svg): string
    {
        if(!extension_loaded('gd'))throw new HttpException(503,'Formatted chart export needs PHP GD. The printable Hub report remains available.');
        if(strlen($svg)>1048576||preg_match('/<!DOCTYPE|<!ENTITY|\bon[a-z]+\s*=|\bhref\s*=|url\s*\(/i',$svg))throw new HttpException(422,'A saved chart cannot be safely exported.');
        $dom=new \DOMDocument();$previous=libxml_use_internal_errors(true);
        try{$ok=$dom->loadXML($svg,LIBXML_NONET);libxml_clear_errors();}finally{libxml_use_internal_errors($previous);}
        if(!$ok||!$dom->documentElement||$dom->documentElement->localName!=='svg')throw new HttpException(422,'A saved chart is invalid.');
        $box=preg_split('/[ ,]+/',trim($dom->documentElement->getAttribute('viewBox')?:$dom->documentElement->getAttribute('viewbox')));
        if(count($box)!==4||!is_numeric($box[2])||!is_numeric($box[3])||(float)$box[0]!==0.0||(float)$box[1]!==0.0||(float)$box[2]<100||(float)$box[2]>1600||(float)$box[3]<100||(float)$box[3]>1200)throw new HttpException(422,'A saved chart has unsupported dimensions.');
        $width=(int)ceil((float)$box[2]);$height=(int)ceil((float)$box[3]);$image=imagecreatetruecolor($width*2,$height*2);
        imagefill($image,0,0,imagecolorallocate($image,255,255,255));
        $color=static function(string $value,float $opacity=1)use($image):int{
            if($value===''||$value==='currentColor')$value='#20252a';
            if(!preg_match('/^#([a-f0-9]{6}|[a-f0-9]{3})$/iD',$value))throw new HttpException(422,'A chart uses an unsupported color.');
            $hex=substr($value,1);if(strlen($hex)===3)$hex=$hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
            return imagecolorallocatealpha($image,hexdec(substr($hex,0,2)),hexdec(substr($hex,2,2)),hexdec(substr($hex,4,2)),(int)round(127*(1-max(0,min(1,$opacity)))));
        };
        $number=static function(\DOMElement $node,string $name,float $default=0):float{
            $raw=$node->getAttribute($name);if($raw==='')return $default;
            if(!is_numeric($raw)||!is_finite((float)$raw)||abs((float)$raw)>10000)throw new HttpException(422,'A chart coordinate is unsupported.');return (float)$raw;
        };
        try{
            $nodes=$dom->getElementsByTagName('*');if($nodes->length>12000)throw new HttpException(422,'The saved chart is too complex to export.');
            $operations=0;
            foreach($nodes as $node){
                $tag=$node->localName;
                if(!in_array($tag,['svg','title','desc','line','rect','circle','polyline','path','text'],true)||$node->hasAttribute('transform'))throw new HttpException(422,'A saved chart uses unsupported drawing features. Use the printable Hub report.');
                if(in_array($tag,['svg','title','desc'],true))continue;
                $opacity=$number($node,'opacity',1);
                if($tag==='line'){
                    imagesetthickness($image,max(1,(int)round(2*$number($node,'stroke-width',1))));
                    imageline($image,(int)round(2*$number($node,'x1')),(int)round(2*$number($node,'y1')),(int)round(2*$number($node,'x2')),(int)round(2*$number($node,'y2')),$color($node->getAttribute('stroke'),$opacity));
                }elseif($tag==='rect'){
                    $x=$number($node,'x');$y=$number($node,'y');$w=$number($node,'width');$h=$number($node,'height');
                    if($w<0||$h<0)throw new HttpException(422,'Invalid chart rectangle.');
                    imagefilledrectangle($image,(int)round(2*$x),(int)round(2*$y),(int)round(2*($x+$w)),(int)round(2*($y+$h)),$color($node->getAttribute('fill'),$opacity));
                }elseif($tag==='circle'){
                    $r=$number($node,'r');if($r<0||$r>100)throw new HttpException(422,'Invalid chart point.');
                    imagefilledellipse($image,(int)round(2*$number($node,'cx')),(int)round(2*$number($node,'cy')),(int)round(4*$r),(int)round(4*$r),$color($node->getAttribute('fill'),$opacity));
                }elseif($tag==='polyline'||$tag==='path'){
                    $points=$node->getAttribute('points');
                    if($tag==='path'){
                        $points=$node->getAttribute('d');$coordinate='[-+]?(?:\d+(?:\.\d*)?|\.\d+)(?:[eE][-+]?\d+)?';
                        if(!preg_match('/^\s*M\s*'.$coordinate.'[ ,]+'.$coordinate.'(?:\s*L\s*'.$coordinate.'[ ,]+'.$coordinate.')+\s*$/D',$points)||$node->getAttribute('fill')!=='none')throw new HttpException(422,'A chart path is not a supported saved line.');
                        $points=preg_replace('/[ML]/',' ',$points);
                    }
                    $values=preg_split('/[ ,]+/',trim($points));
                    if(count($values)%2||count($values)>20000)throw new HttpException(422,'Invalid chart line.');
                    foreach($values as $value)if(!is_numeric($value)||!is_finite((float)$value)||abs((float)$value)>10000)throw new HttpException(422,'Invalid chart line coordinate.');
                    $stroke=$color($node->getAttribute('stroke'),$opacity);imagesetthickness($image,max(1,(int)round(2*$number($node,'stroke-width',1))));
                    $dashed=$node->getAttribute('stroke-dasharray')!=='';
                    for($i=2;$i<count($values);$i+=2){
                        if(++$operations>200000)throw new HttpException(422,'The saved chart exceeds the drawing limit.');
                        $x1=2*(float)$values[$i-2];$y1=2*(float)$values[$i-1];$dx=2*(float)$values[$i]-$x1;$dy=2*(float)$values[$i+1]-$y1;$length=max(1,hypot($dx,$dy));
                        if(!$dashed)imageline($image,(int)round($x1),(int)round($y1),(int)round($x1+$dx),(int)round($y1+$dy),$stroke);
                        else for($at=0;$at<$length;$at+=20){if(++$operations>200000)throw new HttpException(422,'The saved chart exceeds the drawing limit.');$end=min($length,$at+12);imageline($image,(int)round($x1+$dx*$at/$length),(int)round($y1+$dy*$at/$length),(int)round($x1+$dx*$end/$length),(int)round($y1+$dy*$end/$length),$stroke);}
                    }
                }elseif($tag==='text'){
                    $text='';foreach($node->childNodes as $child)if($child instanceof \DOMText)$text.=$child->textContent;
                    if(strlen($text)>400)throw new HttpException(422,'Chart label is too long.');
                    // Current Hub axis labels are ASCII dates/numbers; retain any other labels in the document's caption/alt text.
                    $text=function_exists('iconv')?(iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$text)?:$text):(preg_replace('/[^\x20-\x7E]/u','?',$text)??'');
                    $font=3;$tw=max(1,imagefontwidth($font)*strlen($text));$th=imagefontheight($font);$label=imagecreatetruecolor($tw,$th);imagefill($label,0,0,imagecolorallocate($label,255,255,255));imagestring($label,$font,0,0,$text,imagecolorallocate($label,32,37,42));
                    $h=max(12,(int)round(2*$number($node,'font-size',12)));$w=(int)round($tw*$h/$th);$x=2*$number($node,'x');$anchor=$node->getAttribute('text-anchor');if($anchor==='end')$x-=$w;elseif($anchor==='middle')$x-=$w/2;
                    imagecopyresampled($image,$label,(int)round($x),(int)round(2*$number($node,'y')-$h),0,0,max(1,$w),$h,$tw,$th);unset($label);
                }
            }
            ob_start();try{imagepng($image);return (string)ob_get_contents();}finally{ob_end_clean();}
        }finally{unset($image);}
    }
}
