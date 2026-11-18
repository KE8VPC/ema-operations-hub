<?php
declare(strict_types=1);
namespace Modules\ReportsAnalytics;

use App\Core\{HttpException,Request};

/** Calendar presets only: no stored preference, source query or authorization shortcut. */
final class ReportPeriods
{
    public static function options(?\DateTimeImmutable $today=null): array
    {
        $today=($today??new \DateTimeImmutable('today'))->setTime(0,0);
        $month=$today->setDate((int)$today->format('Y'),(int)$today->format('m'),1);
        $ranges=[
            'last7'=>['Last 7 days',$today->modify('-6 days'),$today],
            'last30'=>['Last 30 days',$today->modify('-29 days'),$today],
            'month'=>['This month',$month,$today],
            'previous_month'=>['Previous month',$month->modify('-1 month'),$month->modify('-1 day')],
            'year'=>['Year to date',$today->setDate((int)$today->format('Y'),1,1),$today],
        ];
        return array_map(static fn(array $range):array=>['label'=>$range[0],'start'=>$range[1]->format('Y-m-d'),'end'=>$range[2]->format('Y-m-d')],$ranges);
    }

    public static function selection(?\DateTimeImmutable $today=null): ?array
    {
        $period=Request::input('period','');
        if(!is_string($period))throw new HttpException(422,'Select a valid report period.');
        if($period==='')return null;
        $options=self::options($today);
        if(!isset($options[$period]))throw new HttpException(422,'Select a valid report period.');
        return ['start'=>$options[$period]['start'],'end'=>$options[$period]['end']];
    }
}
