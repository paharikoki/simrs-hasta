<?=$this->include('tpl/header')?>
</head>
<body class="text-sm">

    <div class="wrapper">
        <?=$this->renderSection('content') ?>
    </div>
    <?=$this->include('tpl/footer_popup')?>
    <?=$this->renderSection('add_script') ?>
</body>
</html>