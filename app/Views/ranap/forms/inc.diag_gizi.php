
<table width="100%" class="table table-bordered table-hover">
  <tr class="bg-teal">
		<td colspan="3" align="center">Diagnosis Gizi</td>
		
	</tr>
	 <tr>
		<td class="text-center text-bold" width="33%">Problem</td>
		<td class="text-center text-bold" width="33%"> Etiologi</td>
		<td class="text-center text-bold">Sign &amp; Symptoms</td>
	</tr>
	<tr>
		<td colspan="3" class="text-center text-bold">Domain Intake</td>
		
	</tr>
	 <tr>
		<td width="33%"><?php
        $array_item = ['Peningkatan kebutuhan energi'=>'1','Asupan makanan dan minuman peroral tidak adekuat'=>'2','Keterbatasan penerimaan makanan'=>'3',
        'Peningkatan kebutuhan protein'=>'4','Peningkatan kebutuhan serat'=>'5','Asupan energi - protein tidak adekuat'=>'6','Penurunan kebutuhan karbohidrat'=>'7',
        'Penurunan kebutuhan protein'=>'8','Penurunan kebutuhan lemak'=>'9','Penurunan kebutuhan kolesterol'=>'10','Penurunan kebutuhan serat'=>'11',
        'Penurunan kebutuhan natrium'=>'12','Penurunan kebutuhan kalium'=>'13','Penurunan kebutuhan purin'=>'14','Penurunan kebutuhan cairan'=>'15'];
        echo checkbox_lain('selintake_1',$DIAG_INTAKE_1,$array_item,'100','required','20');
        ?></td>
		<td width="33%"><?php
        $array_item = ['Katabolisme energi'=>'1','Anabolisme energi (Pertumbuhan)'=>'2','Faktor fisiologis'=>'3',
        'Faktor patologis'=>'4','Peningkatan kebutuhan zat gizi'=>'5','Gangguan metabolisme karbohidrat'=>'6',
        'Perubahan metabolisme lemak'=>'7','Perubahan metabolisme purin'=>'8','Perubahan metabolisme '=>'9',
        'Gangguan keseimbangan elektrolit'=>'10','Disfungsi organ liver'=>'11','Disfungsi organ renal/ginjal'=>'12',
        'Disfungsi organ jantung'=>'13','Disfungsi organ empedu'=>'14'];
        echo checkbox_lain('selintake_2',$DIAG_INTAKE_2,$array_item,'100','required','20');
        ?></td>
		<td><?php
        $array_item = ['Kondisi fisik klinis yang berhubungan dengan diagnosa '=>'1','Penurunan BB yang tidak diharapkan'=>'2','Hasil lab abnormal'=>'3',
        'Intake energi tidak cukup dibandingkan dengan kebutuhan'=>'4','Status gizi abnormal'=>'5'];
        echo checkbox_lain('selintake_3',$DIAG_INTAKE_3,$array_item,'100','required','20');
        ?></td>
	</tr>
	<tr>
		<td colspan="3" class="text-center text-bold">Domain Klinik</td>
		
	</tr>
	
	 <tr>
		<td width="33%"><?php
        $array_item = ['Kesulitan menelan '=>'1','Kesulitan mengunyah'=>'2'];
        echo checkbox_lain('selklinik_1',$DIAG_KLINIK_1,$array_item,'100','','20');
        ?></td>
		<td width="33%"><?php
        $array_item = ['Penyebab mekanis'=>'1','Penyebab gerakan'=>'2'];
        echo checkbox_lain('selklinik_2',$DIAG_KLINIK_2,$array_item,'100','','20');
        ?></td>
		<td><?php
        $array_item = ['Intake makanan menurun '=>'1','Keadaan berhubungan diagnosis'=>'2'];
        echo checkbox_lain('selklinik_3',$DIAG_KLINIK_3,$array_item,'100','','20');
        ?></td>
	</tr>
	<tr>
		<td colspan="3" class="text-center text-bold">Domain Behaviour</td>
		
	</tr>
	
	 <tr>
		<td width="33%"><?php
        $array_item = ['Kurangnya pengetahuan tentang gizi dan makanan'=>'1','Kepercayaan yang tidak sesuai dengan kaidah gizi'=>'2','Tidak siap terhadap perubahan diet atau gaya hidup'=>'3',
        'Kurangnya Aktivitas fisik '=>'4'];
        echo checkbox_lain('selbehaviour_1',$DIAG_BEHAVIOUR_1,$array_item,'100','','20');
        ?></td>
		<td width="33%"><?php
        $array_item = ['Pasien belum mendapat edukasi gizi terkait diet'=>'1','Paparan informasi yang salah dari lingkungan'=>'2','Kurangnya dukungan sosial (keluarga)'=>'3',
        'Belum mematuhi rekomendasi diet yang diberikan'=>'4'];
        echo checkbox_lain('selbehaviour_2',$DIAG_BEHAVIOUR_2,$array_item,'100','','20');
        ?></td>
		<td><?php
        $array_item = ['Pasien belum pernah mendapat edukasi'=>'1','Pasien belum pernah mendapat edukasi'=>'2','Masih mengkonsumsi makanan dan minuman manis pada pasien DM'=>'3','Ketidakmampuan untuk memahami perubahan yang dilakukan, penolakan terhadap perubahan yang dilakukan'=>'4'];
        echo checkbox_lain('selbehaviour_3',$DIAG_BEHAVIOUR_3,$array_item,'100','','20');
        ?></td>
	</tr>
</table>