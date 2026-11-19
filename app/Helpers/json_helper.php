<?php
function jsonRes($response, $data = [])
{
    $data = array(
        'response' => $response,
        'data' => $data,
    );
    if ($response == 'validation_error') {
        $data = array(
            'response' => $response,
            'validation' => $data,
        );
    }
    return $data;
}
function jsonGenrateTables($response, $args)
{
    if (!@$args['table']) {
    }
    if (!@$args['data']) {
    }
    if (!@$args['no']) {
        $args['no'] = false;
    }
    if (!@$args['action']) {
        $args['action'] = '';
    }
    if (!@$args['url']) {
        $args['url'] = [];
    }
    if (!@$args['helper']) {
        $args['helper'] = [];
    }

    $fColumns = [];
    $button = '';
    $type_action = explode('|', $args['action']);
    $number = 1;
    $tableTitle = explode("|", $args['table']['title']);
    $tableData = explode("|", $args['table']['data']);
    $dataReturn = [];

    // genrate format column Datatable
    foreach ($tableTitle as $keyTitle => $itemTitle) {
        array_push($fColumns, ['title' => $itemTitle, 'data' => $tableData[$keyTitle]]);
    }

    foreach ($args['data'] as $key => $item) {
        // Cut Array
        foreach ($tableData as $itemData) {
            if ($itemData != 'no' && $itemData != 'action') {
                $dataReturn[$key][$itemData] = $item[$itemData];
            }
        }

        // genrate number 
        if ($args['no'] == true) {
            $dataReturn[$key]['no'] = $number++;
        }

        // genrate action button
        if (count($type_action) != 0) {
            $button = '<div class="btn-group btn-group-sm" role="group" aria-label="Small button group">';
            if (in_array('detail', $type_action)) {
                $button .= '<button class="btn btn-info" data-toggle="modal" data-target="#modalSide" data-page="' . $args['url']['detail'] . '" key="' . $item['ID'] . '">';
                $button .= '<i class="fa fa-search"></i>';
                $button .= '<span>Detail</span>';
                $button .= '</button>';
            }
            if (in_array('edit', $type_action)) {
                $button .= '<button class="btn btn-warning" data-toggle="modal" data-target="#modalSide" data-page="' . $args['url']['edit'] . '" key="' . $item['ID'] . '">';
                $button .= '<i class="fa fa-pencil"></i>';
                $button .= '<span>Ubah</span>';
                $button .= '</button>';
            }
            if (in_array('delete', $type_action)) {
                $button .= '<button class="btn btn-danger ajax-del" data-url="' . base_url($args['url']['delete'] . '/' . $item['ID']) . '">';
                $button .= '<i class="fa fa-trash-o"></i>';
                $button .= '<span>Hapus</span>';
                $button .= '</button>';
            }
            if (in_array('request', $type_action)) {
                if ($item['STATUS'] == '1') {
                    $button .= '<button class="btn btn-primary ajax-acc" data-url="' . base_url('home/accept_request' . '/' . $item['ID']) . '">';
                    $button .= '<i class="fa fa-check"></i> ';
                    $button .= '<span>Accept</span>';
                    $button .= '</button>';
                }
                if (in_array($item['STATUS'], ['2', '3', '4'])) {
                    $button .= '<button class="btn btn-warning" data-toggle="modal" data-target="#modalForm" data-page="' . base_url('home/form_assign') . '" key="' . $item['ID'] . '">';
                    $button .= '<i class="fa fa-list"></i>';
                    $button .= '<span>Assign</span>';
                    $button .= '</button>';
                }
                if (in_array($item['STATUS'], ['1','3'])) {
                    $button .= '<button class="btn btn-primary" data-toggle="modal" data-target="#modalForm" data-page="' . base_url('home/chattings') . '" key="' . $item['ID'] . '">';
                    $button .= '<span>Chat & Checklist</span>';
                    $button .= '</button>';
                }
                if (in_array($item['STATUS'], ['3', '4'])) {
                    $button .= '<button class="btn btn-danger ajax-close" data-url="' . base_url('home/close_request' . '/' . $item['ID']) . '">';
                    $button .= '<i class="fa fa-window-close"></i> ';
                    $button .= '<span>Close</span>';
                    $button .= '</button>';
                }
            }
            $button .= '</div>';
            $dataReturn[$key]['action'] = $button;
        }

        // genrate call helper
        foreach ($args['helper'] as $keyFunct => $itemFunct) {
            $get_data_key = $args['data'][$key][$keyFunct];

            $args_func_replace = str_replace('{data}', $get_data_key, $itemFunct[1]);

            //mencari parameter yang ada di array data
            foreach ($tableData as $itemData) {
                if ($itemData != 'no' && $itemData != 'action') {
                    $get_value = $args['data'][$key][$itemData];
                    $args_func_replace = str_replace('{' . $itemData . '}', $get_value, $args_func_replace);
                }
            }

            $dataReturn[$key][$keyFunct] = @call_user_func_array($itemFunct[0], explode('|', $args_func_replace));
        }
    }

    $return = array(
        'response' => $response,
        'data' => $dataReturn,
        'columns' => $fColumns,
    );
    return $return;
}