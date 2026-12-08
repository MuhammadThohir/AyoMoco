<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'category_id',
        'isbn',
        'title',
        'author',
        'publisher',
        'publication_year',
        'cover',
        'description',
        'stock',
        'available_stock',
        'shelf_location',
    ];

    /**
     * Relasi ke tabel categories.
     * Satu buku memiliki satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke tabel loan_details.
     * Satu buku dapat memiliki banyak detail peminjaman.
     */
    public function loanDetails(): HasMany
    {
        return $this->hasMany(LoanDetail::class);
    }

    /**
     * Relasi ke tabel stock_logs.
     * Satu buku dapat memiliki banyak riwayat perubahan stok.
     */
    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class);
    }
}
