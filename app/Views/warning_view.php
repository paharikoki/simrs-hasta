<?php
if($type==1){
?>
<script>
alert('Kamu Tidak Berhak Akses Menu Ini');
self.location='<?=base_url()?>';
</script>
<?php
}elseif($type==2){
?>
<script>
alert('Kamu Tidak Berhak Akses Modul Ini');
self.location='<?=base_url()?>';
</script>
<?php
} else {
?>
<script>
let message = '<?= $message ?>';
console.log(message);
alert(message);
window.close();
</script>
<?php
}
?>