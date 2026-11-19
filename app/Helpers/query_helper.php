<?php

use App\Models\Mfarmasi;
use App\Models\Table\ObatDetail;

function getDetailObat($idObat)
{
    $obatDetailModel = new ObatDetail();
    $obatDetailModel = $obatDetailModel->where('IDOBAT', $idObat)->findAll();

    return $obatDetailModel;
}

function getDataProdusen()
{
    $farmasiModel = new Mfarmasi();
    $produsenModel = $farmasiModel->qprodusen(0);

    return $produsenModel;
}
