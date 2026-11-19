

if (typeof $.fn.tablecomplete === "undefined") {
 
    $.widget("custom.tablecomplete", $.ui.autocomplete, {
 
        _renderMenu: function (ul, items) {
            var self = this;
            ul.empty();
 
            var $table = $(
                '<table class="table table-sm table-bordered mb-0" ' +
                'style="font-size:12px;width:100%;border-collapse:collapse;">' +
                '<thead>' +
                  '<tr style="background:#eef2ff;">' +
                    '<th style="width:200px;padding:7px 10px;color:#1a56db;font-size:11px;text-transform:uppercase;border-bottom:2px solid #1a56db;">Nama Obat</th>' +
                    '<th style="width:120px;padding:7px 10px;color:#1a56db;font-size:11px;text-transform:uppercase;border-bottom:2px solid #1a56db;">Produsen</th>' +
                    '<th style="width:80px; padding:7px 10px;color:#1a56db;font-size:11px;text-transform:uppercase;border-bottom:2px solid #1a56db;">Jenis</th>' +
                    '<th style="width:55px; padding:7px 10px;color:#1a56db;font-size:11px;text-transform:uppercase;border-bottom:2px solid #1a56db;text-align:center;">Stok</th>' +
                    '<th style="width:90px; padding:7px 10px;color:#1a56db;font-size:11px;text-transform:uppercase;border-bottom:2px solid #1a56db;text-align:right;">Harga</th>' +
                    '<th style="padding:7px 10px;color:#1a56db;font-size:11px;text-transform:uppercase;border-bottom:2px solid #1a56db;">Komposisi</th>' +
                  '</tr>' +
                '</thead>' +
                '<tbody></tbody>' +
                '</table>'
            );
 
            ul.append($table);
            var $tbody = $table.find("tbody");
            $.each(items, function (i, item) {
                self._renderItemData($tbody, item);
            });
        },
 
        _renderItem: function (tbody, item) {
            var bgColor = (tbody.find("tr").length % 2 === 0) ? "#fff" : "#faf9f7";
 
            var $tr = $("<tr>")
                .addClass("ui-menu-item")
                .data("ui-autocomplete-item", item)  /* WAJIB agar ui.item terisi */
                .css({ cursor: "pointer", background: bgColor, transition: "background .12s, color .12s" })
                .append(
                    "<td style='padding:8px 10px;border-bottom:1px solid #ece9e4;font-weight:600;'>"                          + (item.nama        || "") + "</td>" +
                    "<td style='padding:8px 10px;border-bottom:1px solid #ece9e4;'>"                                          + (item.produsen    || "") + "</td>" +
                    "<td style='padding:8px 10px;border-bottom:1px solid #ece9e4;'>"                                          + (item.jenis_paten || "") + "</td>" +
                    "<td style='padding:8px 10px;border-bottom:1px solid #ece9e4;text-align:center;font-family:monospace;'>"  + (item.stok        || 0)  + "</td>" +
                    "<td style='padding:8px 10px;border-bottom:1px solid #ece9e4;text-align:right; font-family:monospace;'>"  + (item.harga_format|| 0)  + "</td>" +
                    "<td style='padding:8px 10px;border-bottom:1px solid #ece9e4;font-size:11px;color:#78716c;'>"             + (item.komposisi   || "") + "</td>"
                )
                .appendTo(tbody);
 
            $tr.on("mouseenter", function () {
                $(this).css({ background: "#1a56db", color: "#fff" })
                       .find("td").css("color", "#fff")
                       .filter(":last-child").css("color", "#bfdbfe");
            }).on("mouseleave", function () {
                var idx = $(this).index();
                $(this).css({ background: (idx % 2 === 0) ? "#fff" : "#faf9f7", color: "" })
                       .find("td").css("color", "");
            });
 
            return $tr;
        }
    });
}

function initTablecompleteRacikan($input, rowX, colY) {
 
    /* Hindari init ulang */
    if ($input.data("ui-tablecomplete")) return;
 
    /* Pastikan element ada di DOM */
    if ($input.length === 0) {
        console.warn("initTablecompleteRacikan: element tidak ditemukan", rowX, colY);
        return;
    }
 
    $input.tablecomplete({
        source: function (request, response) {
            $.ajax({
                url      : "<?= base_url('ajaxload/autocomplete_obat_table') ?>",
                type     : "GET",
                dataType : "json",
                data     : {
                    term       : request.term,
                    depo       : $("#seldepo").val(),
                    idcarabayar: <?= $idcarabayar ?>
                },
                success: function (data) { response(data); }
            });
        },
        minLength : 3,
        delay     : 300,
 
        /* focus DIHAPUS — ui.item = null pada custom <tr>, menyebabkan TypeError */
 
        select: function (event, ui) {
            var namaObat = (ui.item.nama || ui.item.value || "").split("(stok")[0].trim();
            $input.val(namaObat);
            $(`#txtobat_itemkode_${rowX}_${colY}`).val(ui.item.kode         || "");
            $(`#txtprodusen_item_${rowX}_${colY}`).val(ui.item.produsen     || "");
            $(`#txtstok_item_${rowX}_${colY}`)    .val(ui.item.stok         || "");
            $(`#txtharga_item_${rowX}_${colY}`)         .val(ui.item.harga_format || "");
            return false;
        },
 
        search: function () {
            $(`#txtobat_itemkode_${rowX}_${colY}`).val("");
        },
 
        close: function () {
            $(this).data().term = null;
        },
 
        open: function () {
            $(this).tablecomplete("widget").css({
                "max-height"   : "400px",
                "overflow-y"   : "auto",
                "overflow-x"   : "hidden",
                "z-index"      : "99999",
                "width"        : "860px",
                "padding"      : "0",
                "border"       : "2px solid #1a56db",
                "border-radius": "0 0 8px 8px",
                "box-shadow"   : "0 4px 20px rgba(0,0,0,.13)"
            });
        }
    });
}

function add_obat_racikan(max_item) {
    var div_target = $('#add_item_4');
    var jumlah     = $('#jumlah_item_4');
    var x          = parseInt(jumlah.val()) + 1;
     
    var div_idnew = 'obatracikanDiv';

     if (x > max_item) {
        alert('Maksimal ' + max_item + ' racikan');
        return false;
    }
 
      let html = `
    <table width="100%" id="${div_idnew}" class="table table-hover table-bordered">
      <tr>
        <td width="5%">${x}.</td>
        <td width="60%">
          <input type="text" name="txtobat1_nama_${x}" id="txtobat1_nama_${x}"
                class="required form-control form-control-sm" value="R${x}">

          <table width="100%" id="obatitemDiv_${x}" class="table table-bordered">
          <thead>
            <tr class="bg-info">
              <th width="55%">Item Obat</th>
              <th width="15%">Dosis</th>
              <th width="20%">Satuan/Catatan</th>
              <th width="10%">&nbsp;</th>
            </tr>
            </thead>
             <tbody id="addrow_item_racikan_${x}">
            <tr>
              <td>
                <input type="text"   name="txtobat_item_${x}_1"     id="txtobat_item_${x}_1"
                                    class="form-control-sm form-control" value=""/>
                <input type="hidden" name="txtobat_itemkode_${x}_1" id="txtobat_itemkode_${x}_1" value=""/>
                <div class="form-row mt-2">
                  <div class="col-4">
                    <input type="text" name="txtprodusen_item_${x}_1" id="txtprodusen_item_${x}_1"
                          class="form-control-sm form-control" value="" placeholder="Produsen" readonly>
                  </div>
                  <div class="col-4">
                    <input type="text" name="txtstok_item_${x}_1" id="txtstok_item_${x}_1"
                          class="form-control-sm form-control" value="" placeholder="Stok" readonly>
                  </div>
                  <div class="col-4">
                    <input type="text" name="txtharga_item_${x}_1" id="txtharga_item_${x}_1"
                          class="form-control-sm form-control" value="" placeholder="Harga" readonly>
                  </div>
                </div>
              </td>
              <td>
                <input type="text" maxlength="6" name="txtobat_item_dosis_${x}_1"
                      id="txtobat_item_dosis_${x}_1" class="form-control-sm form-control" value=""/>
              </td>
              <td>
                <input type="text" maxlength="100" name="txtobat_item_catatan_${x}_1"
                      id="txtobat_item_catatan_${x}_1" class="form-control-sm form-control" value=""/>
              </td>
              <td align="center">
                <button type="button" name="btnadd_row_item_racikan_${x}" id="btnadd_row_item_racikan_${x}" class="btn btn-info btn-sm">
                  <i class="fa fa-plus"></i>
                </button>
              </td>
            </tr>
           </tbody>
          </table>

          <input type="hidden" id="jumlah_item_5_${x}" name="jumlah_item_5_${x}" value="1"/>
        </td>
        <td width="15%">
          <input type="text" name="txtobat1_bentukracikan_${x}" id="txtobat1_bentukracikan_${x}"
                class="required form-control form-control-sm" value="">
        </td>
        <td width="10%">
          <input type="number" min="0" max="200" name="txtobat1_jumlah_${x}" id="txtobat1_jumlah_${x}"
                class="required form-control form-control-sm">
        </td>
        <td width="10%">
          <input type="text" name="txtobat1_signa_${x}" id="txtobat1_signa_${x}"
                class="required form-control form-control-sm">
        </td>
      </tr>
    </table>`;
      $('table#'+div_idnew+':last').focus();
        $(html).appendTo(div_target);
        jumlah.val(x);

      
    return false;
   
 
}

function add_item_obat(maxRow, x) {
 
    var $tbody  = $(`#addrow_item_racikan_${x}`);
    var $jumlah = $(`#jumlah_item_5_${x}`);
    var y       = parseInt($jumlah.val()) + 1;
 
    if (y > maxRow) {
        alert('Maksimal ' + maxRow + ' item obat');
        return false;
    }
 
    var html = `
    <tr id="row_item_racikan_${x}_${y}">
        <td>
            <input type="text"   name="txtobat_item_${x}_${y}"     id="txtobat_item_${x}_${y}"
                                 class="form-control-sm form-control required" value=""/>
            <input type="hidden" name="txtobat_itemkode_${x}_${y}" id="txtobat_itemkode_${x}_${y}" value=""/>
            <div class="form-row mt-2">
                <div class="col-4">
                    <input type="text" name="txtprodusen_item_${x}_${y}" id="txtprodusen_item_${x}_${y}"
                           class="form-control-sm form-control" value="" placeholder="Produsen" readonly>
                </div>
                <div class="col-4">
                    <input type="text" name="txtstok_item_${x}_${y}" id="txtstok_item_${x}_${y}"
                           class="form-control-sm form-control" value="" placeholder="Stok" readonly>
                </div>
                <div class="col-4">
                    <input type="text" name="txtharga_item_${x}_${y}" id="txtharga_item_${x}_${y}"
                           class="form-control-sm form-control" value="" placeholder="Harga" readonly>
                </div>
            </div>
        </td>
        <td>
            <input type="text" maxlength="6" name="txtobat_item_dosis_${x}_${y}"
                   id="txtobat_item_dosis_${x}_${y}" class="form-control-sm form-control required" value=""/>
        </td>
        <td>
            <input type="text" maxlength="100" name="txtobat_item_catatan_${x}_${y}"
                   id="txtobat_item_catatan_${x}_${y}" class="form-control-sm form-control" value=""/>
        </td>
        <td align="center">
            <button type="button" class="btn btn-danger btn-xs btnhapus_el_item_racikan"
                    data-idracikan="${x}" data-row="${y}">
                <i class="fa fa-times"></i>
            </button>
        </td>
    </tr>`;
 
    $tbody.append(html);
    $jumlah.val(y);
 
    /* Pasang tablecomplete SETELAH elemen ada di DOM */
    initTablecompleteRacikan($(`#txtobat_item_${x}_${y}`), x, y);
 
    return false;
}
   
function removeElement_new(dividnew,divjumlah,divtarget) {
  
	var divtarget = $('#'+divtarget);
	var jumlah = $('#'+divjumlah).val();
	var div_idnew = 'input'+(jumlah)+'Div';
	var olddiv = $('table#'+div_idnew);

	$('table#'+dividnew+':last').remove();
	/*divtarget.find(olddiv).remove();*/

	if (jumlah >  1){
	jumlah--;
	$('#'+divjumlah).val(jumlah);

	}
	return false;
}	


function cleanNumber(val) {
    if (val === "" || val === null || val === undefined) return 0;
    val = String(val).trim();

    var dotCount   = (val.match(/\./g) || []).length;
    var commaCount = (val.match(/,/g)  || []).length;

    if (commaCount > 0) {
        // "1.234,56" → hapus titik ribuan, koma jadi titik desimal
        val = val.replace(/\./g, "").replace(",", ".");
    } else if (dotCount > 1) {
        // "1.234.567" → titik semua adalah ribuan
        val = val.replace(/\./g, "");
    }
    // "541.68" → langsung parseFloat, sudah benar

    return parseFloat(val) || 0;
}

function formatRupiah(angka, desimal) {
    desimal = (desimal === undefined) ? 2 : desimal;
    return parseFloat(angka)
        .toFixed(desimal)
        .replace(".", ",")
        .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function hitungSubtotal(rowNum) {
    var harga  = cleanNumber($("#txtharga_"       + rowNum).val());
    var jumlah = cleanNumber($("#txtobat_jumlah_" + rowNum).val());

    // Math.round *100/100 → hindari floating point drift
    var subtotal = Math.round(harga * jumlah * 100) / 100;

    $("#txtsubtotal_" + rowNum).val(formatRupiah(subtotal));

    hitungTotal(); // panggil setelah subtotal di-set
}

function hitungTotal() {
    var total = 0;

    $("[id^='txtsubtotal_']").each(function () {
        var raw = $(this).val();
        var num = cleanNumber(raw);
        console.log("id:", this.id, "| raw:", raw, "| parsed:", num); // hapus setelah OK
        total += num;
    });

    total = Math.round(total * 100) / 100;
    console.log("TOTAL:", total); // hapus setelah OK

    // .val() untuk <input>, .text() untuk <span>/<div>
    var $el = $("#txttotal_harga");
    if ($el.is("input, textarea, select")) {
        $el.val(formatRupiah(total));
    } else {
        $el.text(formatRupiah(total));
    }
}

function renumberRow() {
    let no = 1;
    $('#add_new_row tr').each(function () {
        let row = $(this);

        row.attr('id', 'row_' + no);

        let btn = row.find('.btnhapus_el');

        if (btn.length) {
            btn.attr('data-id', no);
        }

        let btnHtml = btn.length ? btn[0].outerHTML : '';

        row.find('td:first').html(no + '. ' + btnHtml);

        row.find('input, select, textarea').each(function () {

            let oldId   = $(this).attr('id');
            let oldName = $(this).attr('name');

            if (oldId) {
                $(this).attr(
                    'id',
                    oldId.replace(/_\d+$/, '_' + no)
                );
            }

            if (oldName) {
                $(this).attr(
                    'name',
                    oldName.replace(/_\d+$/, '_' + no)
                );
            }

        });

        no++;
    });
  
    currentRow = no - 1;
    $('#jumlah_item_3').val(currentRow);
}

function renumberRowRacikan(idracikan)
{
    let no = 1;

    $("#addrow_item_racikan_" + idracikan + " tr").each(function () {

        let row = $(this);

        // skip row pertama (yang ada tombol +)
        if (no === 1) {
            no++;
            return true;
        }

        // update id tr
        row.attr(
            "id",
            "row_item_racikan_" + idracikan + "_" + no
        );

        // update seluruh input
        row.find("input, select, textarea").each(function () {

            let id   = $(this).attr("id");
            let name = $(this).attr("name");

            if (id) {

                let arr = id.split('_');
                arr[arr.length - 1] = no;

                $(this).attr("id", arr.join('_'));
            }

            if (name) {

                let arr = name.split('_');
                arr[arr.length - 1] = no;

                $(this).attr("name", arr.join('_'));
            }

        });

        // update tombol hapus
        row.find(".btnhapus_el_item_racikan").attr({
            "data-idracikan": idracikan,
            "data-row": no
        });

        no++;
    });

    // jumlah item sebenarnya
    $("#jumlah_item_5_" + idracikan).val(no - 1);
}

$(document).ready( function () {
   <?=$add_js?>
  $.ajaxSetup({
    async: true,
    cache: true 
  });
	
  $('a.dropdown-toggle').each(function() {
    if (!$(this).siblings('.dropdown-menu').length) {
      $(this).removeClass('dropdown-toggle');
      $(this).removeAttr('data-toggle');
    }
  });
  
  $('#myform1').validate();


  $( "#txttgl_resep" ).datetimepicker({
    changeMonth: true,
    changeYear: true,
    yearRange: "-2:+1",
    dateFormat: "yy-mm-dd",
    timeFormat: "HH:mm"
  });

$(function () {
    $.widget("custom.tablecomplete", $.ui.autocomplete, {
        /* Render seluruh dropdown sebagai <table> */
        _renderMenu: function (ul, items) {
            var self = this;
            ul.empty(); // bersihkan dulu

            var $table = $(
                '<table class="table table-sm table-bordered mb-0" ' +
                'style="font-size:12px; width:100%; border-collapse:collapse;">' +
                    '<thead>' +
                        '<tr style="background:#eef2ff;">' +
                            '<th style="width:220px; padding:5px 8px; color:#1a56db; font-size:11px; text-transform:uppercase; letter-spacing:.05em; border-bottom:2px solid #1a56db;">Nama Obat</th>' +
                            '<th style="width:150px; padding:5px 8px; color:#1a56db; font-size:11px; text-transform:uppercase; letter-spacing:.05em; border-bottom:2px solid #1a56db;">Produsen</th>' +
                            '<th style="width:70px;  padding:5px 8px; color:#1a56db; font-size:11px; text-transform:uppercase; letter-spacing:.05em; border-bottom:2px solid #1a56db; text-align:center;">Jenis</th>' +
                            '<th style="width:70px;  padding:5px 8px; color:#1a56db; font-size:11px; text-transform:uppercase; letter-spacing:.05em; border-bottom:2px solid #1a56db; text-align:center;">Stok</th>' +
                            '<th style="width:110px; padding:5px 8px; color:#1a56db; font-size:11px; text-transform:uppercase; letter-spacing:.05em; border-bottom:2px solid #1a56db; text-align:right;">Harga</th>' +
                            '<th style="padding:5px 8px; color:#1a56db; font-size:11px; text-transform:uppercase; letter-spacing:.05em; border-bottom:2px solid #1a56db;">Komposisi</th>' +
                        '</tr>' +
                    '</thead>' +
                    '<tbody></tbody>' +
                '</table>'
            );

            ul.append($table);

            var $tbody = $table.find("tbody");
            $.each(items, function (index, item) {
                self._renderItemData($tbody, item);
            });
        },

        /* Render setiap baris */
        _renderItem: function (tbody, item) {
            var $tr = $("<tr>")
                .addClass("ui-menu-item")
                .attr("data-value", item.value)
                .css({
                    cursor: "pointer",
                    background: (tbody.find("tr").length % 2 === 0) ? "#fff" : "#faf9f7",
                    transition: "background .12s, color .12s",
                    color: "#000"
                })
                .append(
                    "<td style='padding:5px 8px; border-bottom:1px solid #ece9e4; font-weight:600;'>" + item.nama + "</td>" +
                    "<td style='padding:5px 8px; border-bottom:1px solid #ece9e4;'>" + item.produsen + "</td>" +
                    "<td style='padding:5px 8px; border-bottom:1px solid #ece9e4;'>" + item.jenis_paten + "</td>" +
                    "<td style='padding:5px 8px; border-bottom:1px solid #ece9e4; text-align:right; font-family:monospace;'>" + item.stok + "</td>" +
                    "<td style='padding:5px 8px; border-bottom:1px solid #ece9e4; text-align:right;  font-family:monospace;'>" + item.harga_format + "</td>" +
                    "<td style='padding:5px 8px; border-bottom:1px solid #ece9e4; font-size:11px; color:#000;'>" + item.komposisi  + "</td>"
                )
                .appendTo(tbody);

            /* Hover: biru muda / kembali normal */
            $tr.on("mouseenter", function () {
                $(this).css({ background: "#bfdbfe", color: "#000" })
                      .find("td").css("color", "#000")
                      .filter(":last-child").css("color", "#000");
            }).on("mouseleave", function () {
                var idx = $(this).index();
                $(this).css({ background: (idx % 2 === 0) ? "#fff" : "#faf9f7", color: "#000" })
                .find("td").css("color", "#000");
            });

            return $tr;
        }
    });


    $(document).on("input keyup", "[id*='txtobat_nama_']", function () {
        var $input  = $(this);
        var rowNum  = this.id.match(/txtobat_nama_(\d+)/)[1];

        $("#txtobat_kode_"   + rowNum).val("");
        $("#txtprodusen_"    + rowNum).val("");
        $("#txtstok_"        + rowNum).val("");
        $("#txtharga_"       + rowNum).val("");
        hitungSubtotal(rowNum);
 
       
        if ($input.data("ui-tablecomplete")) return;

        $input.tablecomplete({
            source: function (request, response) {
                $.ajax({
                    url: "<?= base_url('ajaxload/autocomplete_obat_table') ?>",
                    type: "GET",
                    dataType: "json",
                    data: {
                        term: request.term,
                        depo: $("#seldepo").val(),
                        idcarabayar:<?=$idcarabayar?>
                       
                    },
                    success: function (data) {
                        response(data);
                    }
                });
            },
            minLength: 3,
            delay: 300,

            focus: function (event, ui) {
                $input.val(ui.item.nama);
                return false;
            },

            select: function (event, ui) {
                $input.val(ui.item.nama);
                $("#txtobat_kode_"   + rowNum).val(ui.item.kode);
                $("#txtprodusen_"    + rowNum).val(ui.item.produsen);
                $("#txtstok_"        + rowNum).val(ui.item.stok);
                $("#txtharga_"       + rowNum).val(ui.item.harga_format);
                hitungSubtotal(rowNum);
                return false;
            },

            /* Styling dropdown saat terbuka */
            open: function () {
                $(this).tablecomplete("widget").css({
                    "max-height" : "400px",
                    "overflow-y" : "auto",
                    "overflow-x" : "hidden",
                    "z-index"    : "99999",
                    "width"      : "900px",
                    "padding"    : "0",
                    "border"     : "2px solid #1a56db",
                    "border-radius": "0 0 8px 8px",
                    "box-shadow" : "0 4px 20px rgba(0,0,0,.13)"
                });
            }
        });

        /* Trigger search setelah init */
        $input.tablecomplete("search", $input.val());
    });


    $(document).on("keyup change", "[id^=txtobat_jumlah_]", function () {
        var rowNo = this.id.split("_").pop();
        hitungSubtotal(rowNo);
    });

});   


$('#btnadd_row').click(function () {

  let maxRow = 30;
  let currentRow = $('#add_new_row tr').length;

  if (currentRow >= maxRow) {
    alert('Maks 30 item');
    return;
  }

  currentRow++;
  let no = currentRow;

  let html = `	<tr id="row_${no}">
				<td width="4%">  ${no}. 
        <button type="button" class="btn btn-danger btn-xs btnhapus_el" data-id="${no}">
          <i class="fa fa-times"></i>
        </button></td>
				<td width="46%"><input type="text" name="txtobat_nama_${no}" id="txtobat_nama_${no}" class="form-control-sm form-control required" value="" placeholder="[Input Min 3 Char]">
        	<input type="hidden" name="txtobat_kode_${no}" id="txtobat_kode_${no}" class="form-control-sm form-control" value="">
          <div class="form-row mt-2">
              <div class="col-4">
                <input type="text" name="txtprodusen_${no}" id="txtprodusen_${no}" class="form-control-sm form-control" value="" placeholder="Produsen" readonly>
              </div>
              <div class="col-4">
                <input type="text" name="txtstok_${no}" id="txtstok_${no}" class="form-control-sm form-control" value="" placeholder="Stok" readonly>
              </div>
              <div class="col-4">
                <input type="text" name="txtharga_${no}" id="txtharga_${no}" class="form-control-sm form-control required" value="" placeholder="Harga" readonly>
              </div>
            </div>
        </td>
				<td width="10%"><input type="number" min="0" max="200" name="txtobat_jumlah_${no}" id="txtobat_jumlah_${no}" class="form-control-sm form-control required" value="1"></td>
				<td width="10%"><input type="text" name="txtobat_signa_${no}" id="txtobat_signa_${no}" class="form-control-sm form-control required" value=""></td>
				<td width="10%">	<select name="txtobat_rute_${no}" id="txtobat_rute_${no}" class="select2 form-control-sm form-control">
						<option value="">[ Pilih ]</option>
						<?php
						
						foreach($arr_rute as $val) :
						$sel = ($val==@$row['RUTE'])?' selected':'';
						echo '<option value="'.$val.'"'.$sel.'>'.$val.'</option>';
						endforeach;
						?>
          </select></td>
        <td width="10%"><input type="text" name="txtobat_waktu_${no}" id="txtobat_waktu_${no}" class="form-control-sm form-control" value=""></td>
				<td width="10%"><input type="text" name="txtsubtotal_${no}" id="txtsubtotal_${no}" class="form-control-sm form-control required" value="" readonly></td>
			</tr>
  `;

  $('#add_new_row').append(html);
  $('#jumlah_item_3').val(currentRow);
  $('#txtobat_rute_' + currentRow).select2({
    width: '100%'
  });
});

$(document).on('click', '.btnhapus_el', function () {
  $(this).closest('tr').remove();
  renumberRow();
  hitungTotal();
});


$(document).on("click", "[id^='btnadd_row_item_racikan_']", function () {
    var x = this.id.replace("btnadd_row_item_racikan_", "");
    add_item_obat(10, x);
});

$(document).on("focus", "input[id^='txtobat_item_']", function () {
    var match = this.id.match(/txtobat_item_(\d+)_(\d+)/);
    if (!match) return;
    initTablecompleteRacikan($(this), match[1], match[2]);
});
 



$(document).on("click", ".btnhapus_el_item_racikan", function () {

    let idracikan = $(this).data("idracikan");

    $(this).closest("tr").remove();

    renumberRowRacikan(idracikan);

});

<?php 
  echo '
  if($(\'form#myform1\').length) {
  $(\'html, body\').animate({
        scrollTop: $(\'form#myform1\').offset().top
    }, 1000); } ';
?>
	
$(document).on('click', 'button#btntpl_insert', function(event) {
    if ($('select#seltpl_obat').val() != '') {
    $('button#btntpl_insert').attr("disabled", true);

    var no_tabel = $('#jumlah_item_4').val();
    var nama_racikan = $('select#seltpl_obat').val();
    $.get('<?=base_url()?>ajaxload/get_tpl_obat_racikan', { no_tabel: no_tabel,nama_racikan: nama_racikan }, function (data) {
        const get_data = data.split('#');  
        $('input#txtobat1_nama_'+no_tabel).val(get_data[0]);
        $('input#txtobat1_bentukracikan_'+no_tabel).val(get_data[1]);
        $('input#txtobat1_jumlah_'+no_tabel).val(get_data[2]);
        $('input#txtobat1_signa_'+no_tabel).val(get_data[3]);
        $('input#jumlah_item_5_'+no_tabel).val(get_data[4])
        $('#txtobat_item_'+no_tabel+'_1').val(get_data[5]);
        $('#txtobat_itemkode_'+no_tabel+'_1').val(get_data[6]);
        $('#txtobat_item_dosis_'+no_tabel+'_1').val(get_data[7]);
        $('#txtobat_item_catatan_'+no_tabel+'_1').val(get_data[8]);
        $('#add_item_5_'+no_tabel).html(get_data[9]);
        //$('table#obatitemDiv_1').html(data);
       
       console.log(get_data);
        $('button#btntpl_insert').attr("disabled", false);
    });
    toastr.success('load template obat racikan sukses');
  }
});

$(document).on('click', '#btntpl_obat_racikan', function(event) {
	var num = $(this).data('num');
	open_modal('Pilih Template Obat Racikan','<?=base_url()?>browse/tpl_obat_racikan/'+num,'loading..');	
});

$(document).on('click', '#btntpl_buat', function(event) {
	var num = $(this).data('num');
	open_modal('Buat Template Obat Racikan','<?=base_url()?>browse/add_tpl_obat_racikan/'+num,'loading..');	
});

<?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}); /* e: doc ready */


