<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilan Antrian Klinik</title>
    <style>
    @page {
        size: 72mm 297mm;
        /* Set paper size to 72mm width and 297mm height (A4 size) */
        margin: 0;
        /* Remove default page margins */
    }

    body {
        font-family: sans-serif;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 72mm;
        /* Set container width to match paper width */
        margin: 0 auto;
        text-align: center;
        padding: 10px;
        /* Add some padding for better presentation */
    }

    .header {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .queue-info {
        margin-bottom: 5px;
    }

    .queue-info label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .queue-info span {
        display: block;
    }

    .footer {
        font-size: 12px;
        margin-top: 10px;
    }
    </style>
</head>

<body onload="window.print()">
    <div class="container">
        <h1 class="header">RS. KB Hasta Husada</h1>
        <hr>
        <div class="queue-info">
            <label for="queue-number" style="font-size: 20px;">Nomor Antrian</label>
            <span id="queue-number" style="font-size: 100px;"><?= $antrian['NOMOR_ANTRIAN'] ?></span>

            <label for="counter-number" style="font-size: 20px;"><?= $antrian['NAME'] ?></label>
            <hr>

            <span id="date-time"><?= date('d-m-Y H:i:s', strtotime($antrian['CREATEDDATE'])) ?></span>
            <p class="footer">Terima kasih atas kunjungannya</p>
        </div>


    </div>
    <script>
    window.onafterprint = window.close;
    </script>
</body>

</html>