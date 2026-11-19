<?=$this->include('tpl/header')?>
</head>
<body class="hold-transition sidebar-mini layout-fixed text-sm">
<!-- Site wrapper -->
<div class="wrapper">
<?=$this->include('tpl/navbar')?>
<?=$this->include('tpl/sidebar')?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <?=$this->include('tpl/breads')?>
        <?=$this->renderSection('content') ?>
    </div>
    <!-- /.content-wrapper -->

    <?=$this->include('tpl/ai_chat')?>
    <?=$this->include('tpl/footer')?>
    <?=$this->renderSection('add_script') ?>

</body>
</html>