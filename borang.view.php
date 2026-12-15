
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Custom CSS: Warna dan gaya baharu -->
    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #f5edff, #e0f2fe);
            font-family: 'Segoe UI', Tahoma, sans-serif;
            min-height: 100vh;
            color: #26324a;
        }

        .container {
            max-width: 1000px;
        }

        .card {
            border-radius: 20px !important;
            overflow: hidden;
            background-color: #ffffff;
        }

        .card-body {
            padding: 35px !important;
        }

        h2 {
            color: #5145a5;
            letter-spacing: 1px;
        }

        h4 {
            color: #5145a5;
        }

        .form-label {
            color: #344064;
        }

        .form-control {
            border: 1px solid #d6d9ed;
            border-radius: 10px;
            padding: 11px 14px;
            background-color: #fafaff;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #8172d8;
            box-shadow: 0 0 0 0.2rem rgba(129, 114, 216, 0.15);
            background-color: #ffffff;
        }

        .btn {
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(55, 48, 120, 0.15);
        }

        .btn-primary {
            background-color: #6254c7;
            border-color: #6254c7;
        }

        .btn-primary:hover {
            background-color: #4d40a8;
            border-color: #4d40a8;
        }

        .btn-success {
            background-color: #159b86;
            border-color: #159b86;
        }

        .btn-success:hover {
            background-color: #107c6c;
            border-color: #107c6c;
        }

        .btn-warning {
            background-color: #f0b64a;
            border-color: #f0b64a;
            color: #30270f;
        }

        .btn-warning:hover {
            background-color: #dfa333;
            border-color: #dfa333;
            color: #30270f;
        }

        .alert {
            border: none;
            border-radius: 10px;
        }

        .table-responsive {
            border-radius: 10px;
            overflow-x: auto;
        }

        .table {
            border-color: #e1e4f0;
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #5145a5;
            color: white;
            white-space: nowrap;
        }

        .table tbody tr:nth-child(even) {
            background-color: #f5f4ff;
        }

        .table td,
        .table th {
            padding: 12px;
        }

        hr {
            border-color: #dcdcf0;
            opacity: 1;
        }

        .footer-text {
            color: #777b98;
        }

        @media (max-width: 576px) {
            .card-body {
                padding: 22px !important;
            }

            h2 {
                font-size: 24px;
            }

            .d-flex.justify-content-end {
                justify-content: center !important;
            }

            .d-flex.justify-content-end .btn {
                flex: 1;
            }
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="card shadow border-0 mx-auto" style="max-width: 850px;">
        <div class="card-body p-4 p-md-5">

            <!-- Butang pilihan -->
            <div class="d-flex justify-content-end gap-2 mb-4 flex-wrap">

                <a href="index.php?action=session"
                   class="btn btn-primary">Session</a>

                <a href="index.php?action=cookies"
                   class="btn btn-success">Cookies</a>

                <a href="index.php?action=mysql"
                   class="btn btn-warning">MySQL</a>

            </div>

            <!-- Tajuk -->
            <h2 class="text-center fw-bold mb-2">
                BORANG PERMOHONAN
            </h2>

            <p class="text-center text-muted mb-4">
                Sila lengkapkan semua maklumat yang diperlukan.
            </p>

            <hr class="mb-4">

            <!-- Mesej -->
            <?php if ($message): ?>
                <div class="alert alert-<?= htmlspecialchars($messageType) ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <!-- Borang -->
            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="nama"
                           class="form-control"
                           placeholder="Masukkan nama penuh"
                           value="<?= htmlspecialchars($formData['nama']) ?>"
                           required>

                    <?php if (isset($errors['nama'])): ?>
                        <small class="text-danger">
                            <?= htmlspecialchars($errors['nama']) ?>
                        </small>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        No. IC <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="ic"
                           class="form-control"
                           placeholder="Contoh: 000000000000"
                           value="<?= htmlspecialchars($formData['ic']) ?>"
                           required>

                    <?php if (isset($errors['ic'])): ?>
                        <small class="text-danger">
                            <?= htmlspecialchars($errors['ic']) ?>
                        </small>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email <span class="text-danger">*</span>
                    </label>

                    <input type="email" name="email"
                           class="form-control"
                           placeholder="contoh@email.com"
                           value="<?= htmlspecialchars($formData['email']) ?>"
                           required>

                    <?php if (isset($errors['email'])): ?>
                        <small class="text-danger">
                            <?= htmlspecialchars($errors['email']) ?>
                        </small>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Telefon <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="telefon"
                           class="form-control"
                           placeholder="Masukkan nombor telefon"
                           value="<?= htmlspecialchars($formData['telefon']) ?>"
                           required>

                    <?php if (isset($errors['telefon'])): ?>
                        <small class="text-danger">
                            <?= htmlspecialchars($errors['telefon']) ?>
                        </small>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Tujuan Permohonan <span class="text-danger">*</span>
                    </label>

                    <textarea name="tujuan"
                              class="form-control"
                              rows="4"
                              placeholder="Nyatakan tujuan permohonan anda"
                              required><?= htmlspecialchars($formData['tujuan']) ?></textarea>

                    <?php if (isset($errors['tujuan'])): ?>
                        <small class="text-danger">
                            <?= htmlspecialchars($errors['tujuan']) ?>
                        </small>
                    <?php endif; ?>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Hantar Permohonan
                    </button>
                </div>

            </form>

            <!-- OUTPUT SESSION DAN COOKIES -->
            <?php if ($action === "session" || $action === "cookies"): ?>

                <?php if (!empty($displayData)): ?>

                    <hr class="my-4">

                    <h4 class="fw-bold mb-3">Output Maklumat</h4>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">

                            <tbody>
                                <?php if (isset($displayData['nama'])): ?>
                                <tr>
                                    <th width="35%">Nama</th>
                                    <td><?= htmlspecialchars($displayData['nama']) ?></td>
                                </tr>
                                <?php endif; ?>

                                <?php if (isset($displayData['ic'])): ?>
                                <tr>
                                    <th>No. IC</th>
                                    <td><?= htmlspecialchars($displayData['ic']) ?></td>
                                </tr>
                                <?php endif; ?>

                                <?php if (isset($displayData['email'])): ?>
                                <tr>
                                    <th>Email</th>
                                    <td><?= htmlspecialchars($displayData['email']) ?></td>
                                </tr>
                                <?php endif; ?>

                                <?php if (isset($displayData['telefon'])): ?>
                                <tr>
                                    <th>Telefon</th>
                                    <td><?= htmlspecialchars($displayData['telefon']) ?></td>
                                </tr>
                                <?php endif; ?>

                                <?php if (isset($displayData['tujuan'])): ?>
                                <tr>
                                    <th>Tujuan Permohonan</th>
                                    <td><?= htmlspecialchars($displayData['tujuan']) ?></td>
                                </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>

                <?php endif; ?>

            <?php endif; ?>

            <!-- OUTPUT MYSQL -->
            <?php if ($action === "mysql" && !empty($mysqlRows)): ?>

                <hr class="my-4">

                <h4 class="fw-bold mb-3">Rekod Dalam MySQL Database</h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>No. IC</th>
                                <th>Email</th>
                                <th>Telefon</th>
                                <th>Tujuan</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($mysqlRows as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['no_ic']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['telefon']) ?></td>
                                    <td><?= htmlspecialchars($row['tujuan']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>

    <p class="text-center footer-text mt-3 small">
        Sistem Pengurusan Borang Permohonan
    </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
