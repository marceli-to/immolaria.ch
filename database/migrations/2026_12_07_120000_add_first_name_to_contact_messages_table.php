<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The form asks for first name and surname apart; `name` holds the surname from now on. */
return new class extends Migration
{
	public function up(): void
	{
		Schema::table('contact_messages', function (Blueprint $table) {
			$table->string('first_name')->nullable()->after('salutation');
		});
	}

	public function down(): void
	{
		Schema::table('contact_messages', function (Blueprint $table) {
			$table->dropColumn('first_name');
		});
	}
};
