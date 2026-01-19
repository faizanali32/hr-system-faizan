<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('firstname');
            $table->string('lastname');
            $table->string('email')->unique(); 
            $table->date('date_of_birth'); 
            $table->string('gender'); 
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
            $table->foreignId('designation_id')->constrained('designations')->onDelete('cascade');
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->foreignId('relation_id')->constrained('relations')->onDelete('cascade');
    
            $table->date('joining_date'); 
            $table->decimal('salary', 10, 2); 
    
           
            $table->string('contact_number')->unique();
            $table->string('identity_number')->unique(); 
    
            $table->text('permanent_address'); 
            $table->text('current_address');
            $table->text('emergency_address');
    
           
            $table->string('emergency_contact'); 
    
            $table->timestamps(); 
        });
    }
    
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
    }
};
