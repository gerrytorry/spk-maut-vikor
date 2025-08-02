<form action="{{ route('alternatif.update', ['id' => $alternatif->id]) }}" method="POST" id="frmEditAlternatif">
    @csrf
    <div class="row">
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-barcode" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 7v-1a2 2 0 0 1 2 -2h2"></path>
                        <path d="M4 17v1a2 2 0 0 0 2 2h2"></path>
                        <path d="M16 4h2a2 2 0 0 1 2 2v1"></path>
                        <path d="M16 20h2a2 2 0 0 0 2 -2v-1"></path>
                        <path d="M5 11h1v2h-1z"></path>
                        <path d="M10 11l0 2"></path>
                        <path d="M14 11h1v2h-1z"></path>
                        <path d="M19 11l0 2"></path>
                    </svg>
                </span>
                <input type="text" value="{{ $alternatif->kode_alternatif }}" id="kode_alternatif"
                    name="kode_alternatif" class="form-control" placeholder="Kode Alternatif" required>
            </div>
        </div>
        <div class="col-12">
            <div class="input-icon mb-3">
                <span class="input-icon-addon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                        <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                    </svg>
                </span>
                <input type="text" id="nama_alternatif" name="nama_alternatif"
                    value="{{ $alternatif->nama_alternatif }}" class="form-control" placeholder="Nama Alternatif"
                    required>
            </div>
        </div>

        <div class="col-12">
            <div class="form-group">
                <button class="btn btn-primary w-100" type="submit">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</form>

<script>
    $("#frmEditAlternatif").submit(function() {
        var kode_alternatif = $("#frmEditAlternatif").find("#kode_alternatif").val()
        var nama_alternatif = $("#frmEditAlternatif").find("#nama_alternatif").val()

        if (kode_alternatif == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Kode Alternatif Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#kode_alternatif").focus();
            return false;
        } else if (nama_alternatif == '') {
            Swal.fire({
                title: 'Oops!',
                text: 'Nama Alternatif Harus Diisi',
                icon: 'warning',
                confirmButtonText: 'OK'
            })
            $("#nama_alternatif").focus();
            return false;
        }
    });
</script>
