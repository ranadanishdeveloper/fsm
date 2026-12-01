<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->integer('enabled_whatsapp')->default(0)->after('enabled_sms');
        });

        Schema::table('w_o_requests',function(Blueprint $table){
            $table->integer('archive')->default(0)->after('parent_id');
        });

         Schema::table('work_orders', function (Blueprint $table) {
            $table->integer('archive')->default(0)->after('parent_id');
         });

        Schema::table('assets',function(Blueprint $table){
           $table->integer('client_id')->after('name');
        });

        Schema::table('service_parts',function(Blueprint $table){
            $table->integer('assign');
        });

        Schema::table('assets',function(Blueprint $table){
            $table->integer('assign');
        });
    }

    public function down()
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn('enabled_whatsapp');
        });

        Schema::table('w_o_requests',function(Blueprint $table){
           $table->dropColumn('archive');
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropColumn('archive');
        });

        Schema::table('assets',function(Blueprint $table){
           $table->dropColumn('client_id');
        });

        Schema::table('service_parts',function(Blueprint $table){
            $table->dropColumn('assign');
        });

        Schema::table('assets',function(Blueprint $table){
            $table->dropColumn('assign');
        });
    }
};
