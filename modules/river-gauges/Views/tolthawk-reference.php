<?php
use App\Core\{Config, View};

$referenceZone = new DateTimeZone((string)Config::get('app.timezone', 'America/New_York'));
$formatReferenceDate = static fn(string $utc): string =>
    (new DateTimeImmutable($utc))->setTimezone($referenceZone)->format('M j, Y, g:i:s a T');
$image = 'https://sensors.tolthawk.com/media/camera/614/110_L_1.jpg';
$source = 'https://sensors.tolthawk.com/Home/Index?regionId=60&locationId=614&chartType=5&from=-20&to=0&weatherIds=&tidalId=null';
?>
<section class="card mt-3" aria-labelledby="tolthawk-reference-title">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <h2 id="tolthawk-reference-title" class="h4">Auglaize County Camera 1</h2>
                <p><span class="badge text-bg-secondary">Offline</span> <span class="text-body-secondary">ToltHawk archival reference</span></p>
                <dl class="mb-3">
                    <dt>Last reported level</dt>
                    <dd>15.31 ft · Falling</dd>
                    <dt>Reading recorded</dt>
                    <dd><time datetime="2024-04-30T13:47:17Z"><?=View::e($formatReferenceDate('2024-04-30T13:47:17Z'))?></time></dd>
                </dl>
                <a href="<?=View::e($source)?>" target="_blank" rel="noopener noreferrer">Open ToltHawk source</a>
            </div>
            <div class="col-md-6">
                <figure class="mb-0">
                    <a href="<?=View::e($image)?>" target="_blank" rel="noopener noreferrer">
                        <img src="<?=View::e($image)?>" class="img-fluid rounded" loading="lazy" referrerpolicy="no-referrer"
                            alt="Open the saved Auglaize County Camera 1 image">
                    </a>
                    <figcaption class="small text-body-secondary mt-1">
                        Image captured <time datetime="2024-04-30T18:39:40Z"><?=View::e($formatReferenceDate('2024-04-30T18:39:40Z'))?></time>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>
