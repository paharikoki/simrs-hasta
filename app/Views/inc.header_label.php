    <?php 
    $title = (trim($rpx[0]['TITLE'])!='')?$rpx[0]['TITLE'].' ':'';
    $nik = ($rpx[0]['NOKTP']!='')?$rpx[0]['NOKTP']:'';
    $data=array('title'=>$title,'namapasien'=>$rpx[0]['NAMA'],'tgllahir'=>dateformatindo($rpx[0]['TGLLAHIR'],71),'norm'=>$nomr,
    'alamat'=>$rpx[0]['ALAMAT'].' '.$rpx[0]['NAMAKECAMATAN'],'sex'=>$rpx[0]['JENISKELAMIN'],'umur'=>$rpx[0]['UMUR'],'nik'=>$nik);
     echo view('headprint_1_view.php',$data); 
     ?>