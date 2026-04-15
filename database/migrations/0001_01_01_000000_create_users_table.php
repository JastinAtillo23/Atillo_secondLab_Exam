public function up(): void
{
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email')->unique();
        $table->string('course');
        $table->tinyInteger('year_level');
        $table->string('contact_number')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('students');
}