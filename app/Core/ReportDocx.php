<?php
declare(strict_types=1);
namespace App\Core;

/** Private, self-contained Word interchange for editable Google Docs imports. */
final class ReportDocx
{
    private array $media=[];
    private int $mediaSize=0;
    private int $textSize=0;
    private function __construct(private array $approvedImages){}
    private static function xml(string $value):string{return htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u','',$value)??'',ENT_XML1|ENT_QUOTES,'UTF-8');}
    private static function classes(\DOMElement $node):array{return preg_split('/\s+/',trim($node->getAttribute('class')));}
    private function run(string $text,bool $bold=false,bool $italic=false):string
    {
        $this->textSize+=mb_strlen($text);if($this->textSize>200000)throw new HttpException(422,'This report exceeds the formatted export text limit.');
        return '<w:r><w:rPr>'.($bold?'<w:b/>':'').($italic?'<w:i/>':'').'</w:rPr><w:t xml:space="preserve">'.self::xml($text).'</w:t></w:r>';
    }
    private function inline(\DOMNode $node,bool $bold=false,bool $italic=false):string
    {
        if($node instanceof \DOMText)return $this->run(preg_replace('/[\s\x{00a0}]+/u',' ',$node->textContent)??'',$bold,$italic);
        if(!$node instanceof \DOMElement)return '';
        $tag=strtolower($node->tagName);if(in_array($tag,['script','style'],true)||in_array('no-print',self::classes($node),true))return '';
        if($tag==='br')return '<w:r><w:br/></w:r>';
        $out='';foreach($node->childNodes as $child)$out.=$this->inline($child,$bold||in_array($tag,['strong','b','th','dt'],true),$italic||in_array($tag,['em','i'],true));return in_array('d-block',self::classes($node),true)?'<w:r><w:br/></w:r>'.$out:$out;
    }
    private function paragraph(string $runs,string $style='Normal',bool $pageStart=false):string
    {
        return '<w:p><w:pPr><w:pStyle w:val="'.$style.'"/>'.($pageStart?'<w:pageBreakBefore/>':'').'</w:pPr>'.$runs.'</w:p>';
    }
    private function image(string $bytes,string $alt,bool $logo=false,bool $chart=false,bool $notes=false):string
    {
        if(strlen($bytes)>2097152)throw new HttpException(422,'An export image exceeds 2 MiB.');
        $info=@getimagesizefromstring($bytes);
        if(!$info||!in_array($info['mime'],['image/png','image/jpeg','image/webp'],true)||$info[0]*$info[1]>10000000)throw new HttpException(422,'A report image cannot be exported safely.');
        if($info['mime']==='image/webp'){
            if(!extension_loaded('gd'))throw new HttpException(503,'WebP logo export requires PHP GD.');
            $image=@imagecreatefromstring($bytes);if(!$image)throw new HttpException(422,'The report logo could not be read.');ob_start();try{imagepng($image);$bytes=(string)ob_get_contents();}finally{ob_end_clean();unset($image);}$info['mime']='image/png';
        }
        if(count($this->media)>=60)throw new HttpException(422,'Choose fewer images or charts for this export.');
        $this->mediaSize+=strlen($bytes);if($this->mediaSize>10485760)throw new HttpException(422,'The report contains too much image data for formatted export.');
        $id=count($this->media)+1;$extension=$info['mime']==='image/jpeg'?'jpg':'png';$name='image'.$id.'.'.$extension;$this->media[$name]=$bytes;
        $scale=min(($logo?1.5:6.5)*914400/$info[0],($logo?1:($chart?2.35:4.3))*914400/$info[1]);$cx=(int)round($info[0]*$scale);$cy=(int)round($info[1]*$scale);
        $drawing='<w:r><w:drawing><wp:inline distT="0" distB="0" distL="0" distR="0"><wp:extent cx="'.$cx.'" cy="'.$cy.'"/><wp:docPr id="'.$id.'" name="'.self::xml($name).'" descr="'.self::xml($alt).'"/><wp:cNvGraphicFramePr><a:graphicFrameLocks noChangeAspect="1"/></wp:cNvGraphicFramePr><a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture"><pic:pic><pic:nvPicPr><pic:cNvPr id="'.$id.'" name="'.self::xml($name).'"/><pic:cNvPicPr/></pic:nvPicPr><pic:blipFill><a:blip r:embed="rIdImage'.$id.'"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill><pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="'.$cx.'" cy="'.$cy.'"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr></pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r>';
        return $this->paragraph($drawing,$chart?($notes?'ChartImageNotes':'ChartImage'):'Image');
    }
    private function table(array $rows,int $columns):string
    {
        if(!$rows)return '';
        if($columns<1||$columns>10||count($rows)>2500)throw new HttpException(422,'An export table exceeds its size limit.');
        $width=9792;$widths=$columns===2?[3427,6365]:array_fill(0,$columns,(int)floor($width/$columns));
        $grid='';foreach($widths as $w)$grid.='<w:gridCol w:w="'.$w.'"/>';
        $xml='<w:tbl><w:tblPr><w:tblW w:w="'.$width.'" w:type="dxa"/><w:tblLayout w:type="fixed"/><w:tblBorders>';
        foreach(['top','left','bottom','right','insideH','insideV'] as $edge)$xml.='<w:'.$edge.' w:val="single" w:sz="4" w:color="D5DADF"/>';
        $xml.='</w:tblBorders><w:tblCellMar><w:top w:w="40" w:type="dxa"/><w:left w:w="90" w:type="dxa"/><w:bottom w:w="40" w:type="dxa"/><w:right w:w="90" w:type="dxa"/></w:tblCellMar></w:tblPr><w:tblGrid>'.$grid.'</w:tblGrid>';
        foreach($rows as $row){
            $xml.='<w:tr><w:trPr>'.(!empty($row['header'])?'<w:tblHeader/>':'').'</w:trPr>';
            for($i=0;$i<$columns;$i++)$xml.='<w:tc><w:tcPr><w:tcW w:w="'.$widths[$i].'" w:type="dxa"/><w:vAlign w:val="top"/>'.(!empty($row['header'])?'<w:shd w:fill="EEF1F4"/>':'').'</w:tcPr>'.($row['cells'][$i]??$this->paragraph('')).'</w:tc>';
            $xml.='</w:tr>';
        }
        return $xml.'</w:tbl>'.$this->paragraph('','Spacer');
    }
    private function blocks(\DOMNode $parent,string $textStyle='Normal'):string
    {
        $out='';$buffer='';
        $flush=function()use(&$out,&$buffer,$textStyle):void{if($buffer!==''){$out.=$this->paragraph($buffer,$textStyle);$buffer='';}};
        foreach($parent->childNodes as $node){
            if($node instanceof \DOMText){if(trim($node->textContent)!=='')$buffer.=$this->inline($node);continue;}
            if(!$node instanceof \DOMElement)continue;
            $tag=strtolower($node->tagName);$classes=self::classes($node);
            if(in_array($tag,['script','style','head'],true)||in_array('no-print',$classes,true))continue;
            if(in_array($tag,['strong','b','em','i','a','span','small','br','code'],true)){$buffer.=$this->inline($node);continue;}
            $flush();
            $page=in_array('print-page-start',$classes,true)||preg_match('/(?:break-before\s*:\s*page|page-break-before\s*:\s*always)/i',$node->getAttribute('style'));
            if(in_array('sitrep-impact-counts',$classes,true))$page=false;
            if($page)$out.=$this->paragraph('','PageStart',true);
            // Keep explicit empty-state wording without spending a heading and body block on each empty narrative.
            if(in_array('report-empty-narrative',$classes,true)){
                $heading=$node->firstElementChild;$value=$heading?->nextElementSibling;
                if($heading&&$value&&strtolower($heading->tagName)==='h2'&&strtolower($value->tagName)==='div'&&!$value->nextElementSibling&&trim($value->textContent)==='None recorded.'&&!$value->getElementsByTagName('img')->length&&!$value->getElementsByTagName('svg')->length){
                    $out.=$this->paragraph($this->inline($heading,true).$this->run(': ').$this->inline($value),'EmptyNarrative');continue;
                }
            }
            if(preg_match('/^h([1-6])$/D',$tag,$match)){$level=(int)$match[1];$out.=$this->paragraph($this->inline($node),$level===1?'Title':'Heading'.min(3,$level-1));}
            elseif($tag==='p'||$tag==='li'||$tag==='figcaption'){
                $next=$node->nextElementSibling;
                $style=$tag==='figcaption'?'Caption':$textStyle;
                if(in_array('report-graph-note',$classes,true))$style=$next&&in_array('report-graph-note',self::classes($next),true)?'ChartNoteNext':'ChartNote';
                elseif($next&&strtolower($next->tagName)==='svg')$style='FigureLabel';
                $out.=$this->paragraph(($tag==='li'?$this->run('• '):'').$this->inline($node),$style);
            }
            elseif($tag==='svg')$out.=$this->image(ReportChartRaster::png($node->ownerDocument->saveXML($node)),$node->getAttribute('aria-label'),false,true,$node->parentNode instanceof \DOMElement&&$node->parentNode->nextElementSibling&&in_array('report-graph-note',self::classes($node->parentNode->nextElementSibling),true));
            elseif($tag==='img'){
                $src=$node->getAttribute('src');$bytes=$this->approvedImages[$src]??null;
                if(preg_match('~^data:image/(png|jpeg);base64,([A-Za-z0-9+/=\r\n]+)$~D',$src,$match))$bytes=base64_decode($match[2],true);
                if(!is_string($bytes))throw new HttpException(422,'A report image is unavailable for private export.');
                $out.=$this->image($bytes,$node->getAttribute('alt'),in_array('report-agency-logo',$classes,true));
            }elseif($tag==='table'){
                if($node->getElementsByTagName('table')->length)throw new HttpException(422,'Nested report tables are not supported by formatted export.');
                $rows=[];$columns=0;
                foreach($node->getElementsByTagName('tr') as $row){
                    $cells=[];$header=true;
                    foreach($row->childNodes as $cell)if($cell instanceof \DOMElement&&in_array(strtolower($cell->tagName),['th','td'],true)){
                        if($cell->getAttribute('colspan')!==''&&$cell->getAttribute('colspan')!=='1'||$cell->getAttribute('rowspan')!==''&&$cell->getAttribute('rowspan')!=='1')throw new HttpException(422,'This report contains merged cells not yet supported by formatted export.');
                        $header=$header&&strtolower($cell->tagName)==='th';$cells[]=strtolower($cell->tagName)==='th'?$this->paragraph($this->inline($cell),'TableText'):($this->blocks($cell,'TableText')?:$this->paragraph('','TableText'));
                    }
                    $columns=max($columns,count($cells));$rows[]=['cells'=>$cells,'header'=>$header];
                }
                $out.=$this->table($rows,$columns);
            }elseif($tag==='dl'){
                $rows=[];$label='';foreach($node->childNodes as $child)if($child instanceof \DOMElement){if($child->tagName==='dt')$label=$this->inline($child);elseif($child->tagName==='dd'){$rows[]=['cells'=>[$this->paragraph($label,'TableText'),$this->blocks($child,'TableText')?:$this->paragraph('','TableText')]];$label='';}}
                $out.=$this->table($rows,2);
            }else $out.=$this->blocks($node,$textStyle);
        }
        $flush();return $out;
    }
    public static function build(string $html,array $approvedImages=[],string $footerText=''):string
    {
        if(!class_exists(\ZipArchive::class))throw new HttpException(503,'Formatted Google export requires PHP ZIP.');
        if(mb_strlen($footerText)>500)throw new HttpException(422,'The export footer exceeds its size limit.');
        if(strlen($html)>12582912||preg_match('/<!DOCTYPE|<!ENTITY/i',$html))throw new HttpException(422,'This report exceeds the export limit or contains unsupported markup.');
        $dom=new \DOMDocument();$previous=libxml_use_internal_errors(true);
        try{$ok=$dom->loadHTML('<?xml encoding="UTF-8">'.$html,LIBXML_NONET);libxml_clear_errors();}finally{libxml_use_internal_errors($previous);}
        if(!$ok)throw new HttpException(422,'The saved report could not be prepared for export.');
        $writer=new self($approvedImages);$body=$writer->blocks($dom->getElementsByTagName('body')->item(0)??$dom);
        $namespaces='xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"';
        $document='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:document '.$namespaces.'><w:body>'.$body.'<w:sectPr><w:footerReference w:type="default" r:id="rIdFooter"/><w:pgSz w:w="12240" w:h="15840"/><w:pgMar w:top="936" w:right="1224" w:bottom="1080" w:left="1224" w:header="360" w:footer="360"/></w:sectPr></w:body></w:document>';
        $styles='<?xml version="1.0" encoding="UTF-8"?><w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:docDefaults><w:rPrDefault><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial"/><w:sz w:val="20"/></w:rPr></w:rPrDefault><w:pPrDefault><w:pPr><w:spacing w:after="100" w:line="260" w:lineRule="auto"/><w:widowControl/></w:pPr></w:pPrDefault></w:docDefaults>';
        foreach(['Normal'=>[20,false],'Title'=>[36,true],'Heading1'=>[28,true],'Heading2'=>[24,true],'Heading3'=>[22,true],'Caption'=>[18,false],'Image'=>[20,false],'PageStart'=>[2,false],'Spacer'=>[2,false],'TableText'=>[20,false],'FigureLabel'=>[18,false],'ChartImage'=>[20,false],'ChartImageNotes'=>[20,false],'ChartNote'=>[18,false],'ChartNoteNext'=>[18,false],'Footer'=>[16,false],'EmptyNarrative'=>[20,false]] as $name=>[$size,$bold]){
            $heading=$name==='Title'||str_starts_with($name,'Heading');
            $styles.='<w:style w:type="paragraph" w:styleId="'.$name.'"'.($name==='Normal'?' w:default="1"':'').'><w:name w:val="'.$name.'"/>'.($name==='Normal'?'':'<w:basedOn w:val="Normal"/>').'<w:pPr>'.($heading?'<w:keepNext/><w:spacing w:before="200" w:after="100"/>'.(str_starts_with($name,'Heading')?'<w:outlineLvl w:val="'.((int)substr($name,-1)-1).'"/>':''):'').(in_array($name,['Image','FigureLabel','ChartImageNotes','ChartNoteNext'],true)?'<w:keepNext/>':'').(in_array($name,['TableText','Footer','Spacer','PageStart'],true)?'<w:spacing w:after="0" w:line="240" w:lineRule="auto"/>':'').($name==='EmptyNarrative'?'<w:keepLines/><w:spacing w:before="60" w:after="80" w:line="240" w:lineRule="auto"/>':'').(in_array($name,['ChartImage','ChartImageNotes'],true)?'<w:jc w:val="center"/>':'').'</w:pPr><w:rPr><w:sz w:val="'.$size.'"/><w:color w:val="20252A"/>'.($bold?'<w:b/>':'').'</w:rPr></w:style>';
        }
        $styles.='</w:styles>';
        $footer='<?xml version="1.0" encoding="UTF-8"?><w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:p><w:pPr><w:pStyle w:val="Footer"/><w:tabs><w:tab w:val="right" w:pos="9792"/></w:tabs></w:pPr>'.$writer->run($footerText).'<w:r><w:tab/></w:r>'.$writer->run('Page ').'<w:fldSimple w:instr="PAGE"><w:r><w:t>1</w:t></w:r></w:fldSimple>'.$writer->run(' of ').'<w:fldSimple w:instr="NUMPAGES"><w:r><w:t>1</w:t></w:r></w:fldSimple></w:p></w:ftr>';
        $relations='<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rIdStyles" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/><Relationship Id="rIdFooter" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/>';
        $id=0;foreach($writer->media as $name=>$bytes){$id++;$relations.='<Relationship Id="rIdImage'.$id.'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/'.$name.'"/>';}$relations.='</Relationships>';
        $types='<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Default Extension="png" ContentType="image/png"/><Default Extension="jpg" ContentType="image/jpeg"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/><Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/><Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/></Types>';
        $path=tempnam(sys_get_temp_dir(),'opshub-docx-');if(!$path)throw new HttpException(503,'Private export temporary storage is unavailable.');chmod($path,0600);
        try{
            $zip=new \ZipArchive();if($zip->open($path,\ZipArchive::CREATE|\ZipArchive::OVERWRITE)!==true)throw new HttpException(503,'Could not create the private report document.');
            try{
                foreach(['[Content_Types].xml'=>$types,'_rels/.rels'=>'<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rIdDocument" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>','word/document.xml'=>$document,'word/styles.xml'=>$styles,'word/footer1.xml'=>$footer,'word/_rels/document.xml.rels'=>$relations] as $name=>$value)if(!$zip->addFromString($name,$value))throw new HttpException(503,'Could not write the report document.');
                foreach($writer->media as $name=>$bytes)if(!$zip->addFromString('word/media/'.$name,$bytes))throw new HttpException(503,'Could not embed a report image.');
            }finally{$zip->close();}
            if(filesize($path)>5*1024*1024)throw new HttpException(422,'The formatted export exceeds 5 MiB. Use fewer evidence images.');
            return (string)file_get_contents($path);
        }finally{if(is_file($path))unlink($path);}
    }
}
