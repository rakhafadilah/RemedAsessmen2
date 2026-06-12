<?php $this->load->view('templates/header', ['title' => 'Dashboard']); ?>

<style>
    body {
        background-color: #f0f2f5 !important;
        background-image: url('<?= base_url('assets/img/traffic_cam.jpg') ?>') !important;
        background-size: cover !important;
        background-position: center !important;
        background-attachment: fixed !important;
        background-repeat: no-repeat !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
    }
    .main-wrapper {
        max-width: 1250px;
        margin: 20px auto;
        padding: 20px;
        background: rgba(240, 242, 245, 0.4); /* Transparan agar background terlihat */
        border-radius: 16px;
    }
    .form-box input, .form-box textarea {
        box-sizing: border-box !important;
    }
</style>

<div class="main-wrapper">

    <div class="header" style="background: #fff; padding: 20px 25px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); margin-bottom: 25px; border: none;">
        <h2 style="font-weight: 800; color: #2d3436; margin: 0; font-size: 24px;">
            Smart Traffic Cam <span style="color: #007bff; margin: 0 10px;">|</span> <span style="font-weight: 600; color: #636e72; font-size: 18px;">Halo, <?= $this->session->userdata('username'); ?></span>
        </h2>
        <div>
            <a href="<?= base_url('auth/logout'); ?>" style="display: inline-block; background: #ff6b6b; color: #fff; padding: 10px 25px; border-radius: 8px; text-decoration: none; font-weight: 800; font-size: 14px; transition: all 0.3s; box-shadow: 0 4px 12px rgba(255,107,107,0.3);">LOGOUT</a>
        </div>
    </div>

    <!-- DASHBOARD STATS (Soal 6) -->
    <div class="stats-container" style="display: flex; justify-content: space-around; margin-bottom: 20px;">
        <div class="stat-card" style="background: #4dabf7; color: #fff; padding: 15px; border-radius: 8px; text-align: center; flex: 1; margin: 0 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h4 style="color: #fff; opacity: 0.9;">Total Monitoring</h4>
            <p style="font-size: 28px; font-weight: bold;"><?= $total_data; ?></p>
        </div>
        <div class="stat-card" style="background: #51cf66; color: #fff; padding: 15px; border-radius: 8px; text-align: center; flex: 1; margin: 0 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h4 style="color: #fff; opacity: 0.9;">Lancar</h4>
            <p style="font-size: 28px; font-weight: bold;"><?= $count_lancar; ?></p>
        </div>
        <div class="stat-card" style="background: #fcc419; color: #fff; padding: 15px; border-radius: 8px; text-align: center; flex: 1; margin: 0 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h4 style="color: #fff; opacity: 0.9;">Padat</h4>
            <p style="font-size: 28px; font-weight: bold;"><?= $count_padat; ?></p>
        </div>
        <div class="stat-card" style="background: #ff6b6b; color: #fff; padding: 15px; border-radius: 8px; text-align: center; flex: 1; margin: 0 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h4 style="color: #fff; opacity: 0.9;">Macet</h4>
            <p style="font-size: 28px; font-weight: bold;"><?= $count_macet; ?></p>
        </div>
    </div>

    <!-- ALERT -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert-success" style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <div class="main" style="display: flex; flex-wrap: wrap; gap: 20px; width: 100%; margin: 0 auto; justify-content: center;">

        <!-- FORM BOX -->
        <div class="form-box" style="flex: 0 0 320px; padding: 25px; background: #fff; border: none; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1);">
            <h3 style="font-weight: 800; color: #2d3436; margin-bottom: 20px; font-size: 22px; border-left: 5px solid #007bff; padding-left: 15px;">
                <?= $edit['id'] ? 'Edit Monitoring' : 'Tambah Monitoring'; ?>
            </h3>
            <!-- ... (isi form tetap sama) ... -->

            <form action="<?= base_url('dashboard/save'); ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $edit['id']; ?>">
                <input type="hidden" name="foto_lama" value="<?= $edit['foto_bukti']; ?>">

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 700; color: #4b4b4b; margin-bottom: 8px;">Lokasi CCTV:</label>
                    <input name="lokasi_cctv" value="<?= set_value('lokasi_cctv', $edit['lokasi_cctv']); ?>" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-weight: 600;" placeholder="Contoh: Perempatan Pasteur" required>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 700; color: #4b4b4b; margin-bottom: 8px;">Waktu Monitoring:</label>
                    <input type="datetime-local" name="waktu_monitoring" value="<?= set_value('waktu_monitoring', str_replace(' ', 'T', $edit['waktu_monitoring'])); ?>" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-weight: 600;" required>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 700; color: #4b4b4b; margin-bottom: 8px;">Jumlah Kendaraan:</label>
                    <input type="number" name="jumlah_kendaraan" value="<?= set_value('jumlah_kendaraan', $edit['jumlah_kendaraan']); ?>" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-weight: 600;" placeholder="0" required>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 700; color: #4b4b4b; margin-bottom: 8px;">Deskripsi:</label>
                    <textarea name="deskripsi" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-weight: 600; min-height: 100px;" placeholder="Tuliskan detail kondisi lalu lintas..." required><?= set_value('deskripsi', $edit['deskripsi']); ?></textarea>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 700; color: #4b4b4b; margin-bottom: 8px;">File Bukti:</label>
                    <?php if($edit['foto_bukti']): ?>
                        <div style="margin-bottom: 10px; border: 1px solid #ddd; padding: 5px; display: inline-block; border-radius: 4px;">
                            <img src="<?= base_url('assets/uploads/'.$edit['foto_bukti']); ?>" style="max-width: 150px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto_bukti" style="width: 100%; color: #888;">
                </div>

                <div style="display: flex; align-items: center; gap: 15px;">
                    <button type="submit" style="flex: 2; background: #007bff; color: #fff; border: none; padding: 14px; border-radius: 8px; cursor: pointer; font-weight: 800; font-size: 16px; transition: background 0.3s; box-shadow: 0 4px 12px rgba(0,123,255,0.3);">
                        <?= $edit['id'] ? 'Update Data' : 'Simpan Data'; ?>
                    </button>
                    <?php if($edit['id']): ?>
                        <a href="<?= base_url('dashboard'); ?>" style="flex: 1; text-align: center; color: #666; text-decoration: none; font-weight: 700; border: 2px solid #e0e0e0; padding: 12px; border-radius: 8px;">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="table-box" style="flex: 2; min-width: 500px; padding: 25px; background: #fff; border: none; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.1);">
            <h3 style="font-weight: 800; color: #2d3436; margin-bottom: 20px; font-size: 22px; border-left: 5px solid #007bff; padding-left: 15px;">
                Data Monitoring Anda
            </h3>

            <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
                <thead>
                    <tr>
                        <th style="background: #f8f9fa; color: #4b4b4b; font-weight: 800; text-transform: uppercase; font-size: 12px; padding: 15px; border-bottom: 2px solid #dee2e6; text-align: left; border-top-left-radius: 8px;">Lokasi CCTV</th>
                        <th style="background: #f8f9fa; color: #4b4b4b; font-weight: 800; text-transform: uppercase; font-size: 12px; padding: 15px; border-bottom: 2px solid #dee2e6; text-align: left;">Waktu Monitoring</th>
                        <th style="background: #f8f9fa; color: #4b4b4b; font-weight: 800; text-transform: uppercase; font-size: 12px; padding: 15px; border-bottom: 2px solid #dee2e6; text-align: left;">Jumlah</th>
                        <th style="background: #f8f9fa; color: #4b4b4b; font-weight: 800; text-transform: uppercase; font-size: 12px; padding: 15px; border-bottom: 2px solid #dee2e6; text-align: left;">Status</th>
                        <th style="background: #f8f9fa; color: #4b4b4b; font-weight: 800; text-transform: uppercase; font-size: 12px; padding: 15px; border-bottom: 2px solid #dee2e6; text-align: left;">Deskripsi</th>
                        <th style="background: #f8f9fa; color: #4b4b4b; font-weight: 800; text-transform: uppercase; font-size: 12px; padding: 15px; border-bottom: 2px solid #dee2e6; text-align: left;">Foto</th>
                        <th style="background: #f8f9fa; color: #4b4b4b; font-weight: 800; text-transform: uppercase; font-size: 12px; padding: 15px; border-bottom: 2px solid #dee2e6; text-align: center; border-top-right-radius: 8px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($monitoring)): ?>
                        <tr><td colspan='7' style="text-align: center; padding: 30px; color: #888; font-weight: 600;">Belum ada data monitoring terdeteksi.</td></tr>
                    <?php else: ?>
                        <?php foreach($monitoring as $row): ?>
                        <tr style="transition: background 0.3s;">
                            <td style="padding: 15px; border-bottom: 1px solid #f1f1f1; font-weight: 700; color: #2d3436;"><?= $row['lokasi_cctv']; ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #f1f1f1; color: #636e72; font-weight: 600; font-size: 13px;">
                                <?= is_numeric($row['waktu_monitoring']) ? date('d M Y, H:i', $row['waktu_monitoring']) : $row['waktu_monitoring']; ?>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #f1f1f1; font-weight: 800; color: #2d3436;"><?= $row['jumlah_kendaraan']; ?></td>
                            <td style="padding: 15px; border-bottom: 1px solid #f1f1f1;">
                                <?php
                                $bg = ''; $color = '#fff';
                                if($row['status_kemacetan'] == 'Lancar') $bg = '#51cf66';
                                elseif($row['status_kemacetan'] == 'Padat') $bg = '#fcc419';
                                elseif($row['status_kemacetan'] == 'Macet') $bg = '#ff6b6b';
                                ?>
                                <span style="background: <?= $bg; ?>; color: <?= $color; ?>; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <?= $row['status_kemacetan']; ?>
                                </span>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #f1f1f1; color: #636e72; font-size: 13px; font-weight: 500; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?= $row['deskripsi']; ?>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #f1f1f1;">
                                <?php if($row['foto_bukti'] && file_exists('./assets/uploads/'.$row['foto_bukti'])): ?>
                                    <div style="width: 80px; height: 60px; overflow: hidden; border-radius: 6px; border: 2px solid #eee; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                        <a href="<?= base_url('assets/uploads/'.$row['foto_bukti']); ?>" target="_blank">
                                            <img src="<?= base_url('assets/uploads/'.$row['foto_bukti']); ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="Bukti">
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #ccc; font-size: 12px;">-</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 15px; border-bottom: 1px solid #f1f1f1;">
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <a href="<?= base_url('dashboard?edit='.$row['id']); ?>" style="display: inline-block; min-width: 65px; padding: 8px 0; background: #51cf66; color: #fff; text-decoration: none; border-radius: 6px; font-size: 11px; text-align: center; font-weight: 800; transition: transform 0.2s; box-shadow: 0 4px 10px rgba(81,207,102,0.3);">Edit</a>
                                    <a href="<?= base_url('dashboard/delete/'.$row['id']); ?>" onclick="return confirm('Hapus data ini?')" style="display: inline-block; min-width: 65px; padding: 8px 0; background: #ff6b6b; color: #fff; text-decoration: none; border-radius: 6px; font-size: 11px; text-align: center; font-weight: 800; transition: transform 0.2s; box-shadow: 0 4px 10px rgba(255,107,107,0.3);">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<?php $this->load->view('templates/footer'); ?>
