<?php  
use Illuminate\Database\Migrations\Migration;  
use Illuminate\Database\Schema\Blueprint;  
use Illuminate\Support\Facades\Schema;  
  
return new class extends Migration  
{  
    public function up()  
    {  
        Schema::table('users', function (Blueprint $table) {  
            $table->enum('role', ['admin', 'doctor', 'receptionist', 'patient'])  
                  ->default('patient')->after('email');  
            $table->string('phone')->nullable();  
            $table->string('profile_photo')->nullable();  
            $table->boolean('is_active')->default(true);  
        });  
    }  
  
    public function down()  
    {  
        Schema::table('users', function (Blueprint $table) {  
            $table->dropColumn(['role', 'phone', 'profile_photo', 'is_active']);  
        });  
    }  
};