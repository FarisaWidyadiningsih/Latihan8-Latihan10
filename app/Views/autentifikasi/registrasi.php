<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">Registrasi Member</h1>
                    </div>
                    <form class="user" method="post" action="<?= base_url('autentifikasi/simpanRegistrasi');?>">
                        <?= csrf_field(); ?>
                        <div class="form-group">
                            <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" value="<?= old('nama'); ?>">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="email" placeholder="Alamat Email" value="<?= old('email'); ?>">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" name="password1" placeholder="Password">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" name="password2" placeholder="Ulangi Password">
                        </div>
                        <button type="submit" class="btn btn-primary btn-user btn-block">Daftar</button>
                    </form>
                    <hr>
                    <div class="text-center">
                        <a class="small" href="<?= base_url('autentifikasi'); ?>">Sudah punya akun? Login!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>