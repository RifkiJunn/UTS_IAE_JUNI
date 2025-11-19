<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>📚 Library Management System</h1>
            <a href="<?= base_url('books/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add New Book
            </a>
        </div>
        
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Judul</th>
                                <th>Pengarang</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Halaman</th>
                                <th>Kategori</th>
                                <th>ISBN</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($books['data']) && count($books['data']) > 0): ?>
                                <?php foreach ($books['data'] as $book): ?>
                                    <tr>
                                        <td><?= $book['id'] ?></td>
                                        <td><?= esc($book['judul']) ?></td>
                                        <td><?= esc($book['pengarang']) ?></td>
                                        <td><?= esc($book['penerbit']) ?></td>
                                        <td><?= $book['tahun_terbit'] ?></td>
                                        <td><?= $book['jumlah_halaman'] ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= $book['kategori'] ?></span>
                                        </td>
                                        <td><?= $book['isbn'] ?></td>
                                        <td>
                                            <span class="badge bg-<?= $book['status'] == 'Tersedia' ? 'success' : 'warning' ?>">
                                                <?= $book['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('books/edit/' . $book['id']) ?>" class="btn btn-sm btn-warning">
                                                Edit
                                            </a>
                                            <a href="<?= base_url('books/delete/' . $book['id']) ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Are you sure want to delete this book?')">
                                                Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center">
                                        <div class="py-4">
                                            <p class="text-muted">No books found. Start by adding a new book!</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>