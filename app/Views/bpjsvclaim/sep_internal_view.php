<div class="table-responsive">
    <table id="table-sep-internal" class="table table-bordered table-striped table-hover" width="100%">
        <thead class="bg-gradient-lightblue">
            <tr>
                <th width="5%">No.</th>
                <th>No. SEP</th>
                <th>No. Surat Kontrol</th>
                <th>Tgl. Rujuk Internal</th>
                <th>Poli Asal</th>
                <th>Poli Tujuan</th>
                <th>Dokter</th>
                <th>Diagnosa</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?= $data?>
        </tbody>
    </table>
</div>
<script type="text/javascript">
var sepInternalTable = null;
$(document).ready(function() {
    if (!$.fn.DataTable.isDataTable('#table-sep-internal')) {
        sepInternalTable = $('#table-sep-internal').DataTable({
            destroy: true,
            select: { style: 'single' },
            order: [[0, "asc"]]
        });
    } else {
        sepInternalTable = $('#table-sep-internal').DataTable();
    }
});