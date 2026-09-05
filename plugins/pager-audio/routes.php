<?php
return [
 ['GET','/pager-audio',Plugins\PagerAudio\Controllers\PagerAudioController::class,'index','pager_audio.view'],
 ['GET','/pager-audio/play',Plugins\PagerAudio\Controllers\PagerAudioController::class,'play','pager_audio.view'],
 ['GET','/pager-audio/incident-links',Plugins\PagerAudio\Controllers\PagerAudioController::class,'incidentLinks','pager_audio.view'],
 ['GET','/admin/pager-audio',Plugins\PagerAudio\Controllers\PagerAudioController::class,'settings','pager_audio.manage'],
 ['POST','/admin/pager-audio',Plugins\PagerAudio\Controllers\PagerAudioController::class,'saveSettings','pager_audio.manage'],
 ['POST','/admin/pager-audio/run',Plugins\PagerAudio\Controllers\PagerAudioController::class,'scanNow','pager_audio.manage'],
 ['POST','/admin/pager-audio/purge',Plugins\PagerAudio\Controllers\PagerAudioController::class,'purgeNow','pager_audio.manage'],
 ['POST','/pager-audio/link',Plugins\PagerAudio\Controllers\PagerAudioController::class,'link','pager_audio.manage'],
 ['POST','/pager-audio/unlink',Plugins\PagerAudio\Controllers\PagerAudioController::class,'unlink','pager_audio.manage'],
 ['POST','/pager-audio/create',Plugins\PagerAudio\Controllers\PagerAudioController::class,'createIncident','pager_audio.manage'],
 ['POST','/pager-audio/ignore',Plugins\PagerAudio\Controllers\PagerAudioController::class,'ignore','pager_audio.manage'],
 ['GET','/admin/pager-audio/agencies',Plugins\PagerAudio\Controllers\AgencyCandidateController::class,'index','pager_audio.manage'],
 ['POST','/admin/pager-audio/agencies/approve',Plugins\PagerAudio\Controllers\AgencyCandidateController::class,'approve','pager_audio.manage'],
 ['POST','/admin/pager-audio/agencies/ignore',Plugins\PagerAudio\Controllers\AgencyCandidateController::class,'ignore','pager_audio.manage'],
 ['POST','/admin/pager-audio/agencies/reprocess',Plugins\PagerAudio\Controllers\AgencyCandidateController::class,'reprocess','pager_audio.manage'],
];
