<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>✏️ Edit Book</h3>
                    </div>
                    <div class="card-body">
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?= session()->getFlashdata('error') ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($book['data'])): ?>
                            <?php $bookData = $book['data']; ?>
                            
                            <form action="<?= base_url('books/update/' . $bookData['id']) ?>" method="post">
                                <div class="mb-3">
                                    <label class="form-label">Judul <span class="text-danger">*</span></label>
                                    <input type="text" name="judul" class="form-control" required 
                                           value="<?= esc($bookData['judul']) ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Pengarang <span class="text-danger">*</span></label>
                                    <input type="text" name="pengarang" class="form-control" required 
                                           value="<?= esc($bookData['pengarang']) ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                                    <input type="text" name="penerbit" class="form-control" required 
                                           value="<?= esc($bookData['penerbit']) ?>">
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                                        <input type="number" name="tahun_terbit" class="form-control" required 
                                               min="1900" max="<?= date('Y') ?>" 
                                               value="<?= $bookData['tahun_terbit'] ?>">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jumlah Halaman <span class="text-danger">*</span></label>
                                        <input type="number" name="jumlah_halaman" class="form-control" required 
                                               min="1" value="<?= $bookData['jumlah_halaman'] ?>">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select name="kategori" class="form-select" required>
                                        <option value="Fiksi" <?= $bookData['kategori'] == 'Fiksi' ? 'selected' : '' ?>>Fiksi</option>
                                        <option value="Non-Fiksi" <?= $bookData['kategori'] == 'Non-Fiksi' ? 'selected' : '' ?>>Non-Fiksi</option>
                                        <option value="Komik" <?= $bookData['kategori'] == 'Komik' ? 'selected' : '' ?>>Komik</option>
                                        <option value="Biografi" <?= $bookData['kategori'] == 'Biografi' ? 'selected' : '' ?>>Biografi</option>
                                        <option value="Ilmiah" <?= $bookData['kategori'] == 'Ilmiah' ? 'selected' : '' ?>>Ilmiah</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">ISBN <span class="text-danger">*</span></label>
                                    <input type="text" name="isbn" class="form-control" required 
                                           value="<?= $bookData['isbn'] ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select" required>
                                        <option value="Tersedia" <?= $bookData['status'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                        <option value="Dipinjam" <?= $bookData['status'] == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                                    </select>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <a href="<?= base_url('books') ?>" class="btn btn-secondary">
                                        ← Back to List
                                    </a>
                                    <button type="submit" class="btn btn-warning">
                                        💾 Update Book
                                    </button>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-danger">
                                Book not found!
                            </div>
                            <a href="<?= base_url('books') ?>" class="btn btn-secondary">
                                ← Back to List
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


