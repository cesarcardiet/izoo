<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewFieldsToDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->text('university_title')->nullable();
            $table->text('medical_college_id')->nullable();
            $table->text('medical_college_reg')->nullable();
            $table->text('insai_reg')->nullable();
            $table->text('mpps_reg')->nullable();
            $table->boolean('home_consultations')->default(false);
        });
    }
    
    public function down()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn('university_title');
            $table->dropColumn('medical_college_id');
            $table->dropColumn('medical_college_reg');
            $table->dropColumn('insai_reg');
            $table->dropColumn('mpps_reg');
            $table->dropColumn('home_consultations');
        });
    }
}
