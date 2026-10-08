<?php
use App\Core\{NerisMedicalDetails,View,Url};
if(NerisMedicalDetails::applicable($report)||NerisMedicalDetails::saved($report)):
$medicalSummary=NerisMedicalDetails::saved($report);$medicalLabels=NerisMedicalDetails::labels();
?>
<section class="card mb-4"><div class="card-body"><h2 class="h5">Medical response details</h2><p>Review this agency's patient-care evaluation, patient status, transport outcome and report reference.</p><?php if(!empty($medicalSummary['details']['patient_care_evaluation'])):?><p><?=View::e($medicalLabels[$medicalSummary['details']['patient_care_evaluation']]??'Review saved evaluation')?></p><?php endif;?><a class="btn btn-outline-primary" href="<?=View::e(Url::to('incidents/neris/medical?incident_id='.$incident['id'].'&organization_id='.$agency['id']))?>">Open medical response details</a></div></section>
<?php endif;?>
