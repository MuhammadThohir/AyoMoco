
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_return_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_return_id')
                  ->constrained('loan_returns')
                  ->cascadeOnDelete();

            $table->foreignId('loan_detail_id')
                  ->constrained('loan_details')
                  ->restrictOnDelete();

            $table->unsignedInteger('quantity')->default(1);

            $table->enum('condition', [
                'good',
                'damaged',
                'lost'
            ])->default('good');

            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['loan_return_id', 'loan_detail_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_return_details');
    }
};
