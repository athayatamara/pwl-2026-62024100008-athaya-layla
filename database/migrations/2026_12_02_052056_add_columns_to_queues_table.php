<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('queues', function (Blueprint $table) {
            $table->foreignId('registration_id')
                ->constrained('registrations')
                ->cascadeOnDelete();

            $table->unsignedInteger('queue_number');

            $table->string('status')->default('waiting');

            $table->unique('registration_id');
        });
    }

    public function down()
    {
        Schema::table('queues', function (Blueprint $table) {
            $table->dropForeign(['registration_id']);
            $table->dropUnique(['registration_id']);
            $table->dropColumn([
                'registration_id',
                'queue_number',
                'status',
            ]);
        });
    }
};