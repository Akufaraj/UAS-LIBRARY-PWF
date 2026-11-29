<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class LibraryAppTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = 'admin'): User
    {
        return User::create([
            'name' => ucfirst($role).' Test',
            'email' => $role.'-'.Str::random(8).'@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }

    private function makeCategory(array $attributes = []): Category
    {
        return Category::create(array_merge([
            'name' => 'Kategori '.Str::random(6),
            'description' => 'Deskripsi kategori.',
        ], $attributes));
    }

    private function makeBook(array $attributes = []): Book
    {
        return Book::create(array_merge([
            'category_id' => $this->makeCategory()->id,
            'code' => 'BK-'.Str::upper(Str::random(6)),
            'title' => 'Judul Buku '.Str::random(5),
            'author' => 'Penulis Buku',
            'publisher' => 'Penerbit Buku',
            'publication_year' => 2024,
            'stock' => 5,
        ], $attributes));
    }

    private function makeMember(array $attributes = []): Member
    {
        return Member::create(array_merge([
            'member_code' => 'MBR-'.Str::upper(Str::random(6)),
            'name' => 'Anggota '.Str::random(5),
            'email' => Str::lower(Str::random(8)).'@example.test',
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 1',
        ], $attributes));
    }

    public function test_guest_diarahkan_ke_halaman_login(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/books')->assertRedirect('/login');
        $this->get('/borrowings')->assertRedirect('/login');
    }

    public function test_admin_dan_petugas_dapat_login(): void
    {
        $admin = $this->makeUser('admin');
        $petugas = $this->makeUser('petugas');

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post('/login', [
            'email' => $petugas->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($petugas);
    }

    public function test_login_gagal_dengan_kredensial_salah(): void
    {
        $user = $this->makeUser('admin');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password-salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_menghapus_sesi_login(): void
    {
        $user = $this->makeUser('admin');

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_dapat_mengelola_user(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->get('/users')->assertOk();

        $this->actingAs($admin)->post('/users', [
            'name' => 'Petugas Baru',
            'email' => 'petugas.baru@example.test',
            'password' => 'rahasia123',
            'role' => 'petugas',
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Petugas Baru',
            'email' => 'petugas.baru@example.test',
            'role' => 'petugas',
        ]);

        $user = User::where('email', 'petugas.baru@example.test')->firstOrFail();
        $oldPassword = $user->password;

        $this->actingAs($admin)->put(route('users.update', $user), [
            'name' => 'Petugas Diperbarui',
            'email' => 'petugas.baru@example.test',
            'password' => '',
            'role' => 'admin',
        ])->assertRedirect(route('users.index'));

        $user->refresh();
        $this->assertSame('Petugas Diperbarui', $user->name);
        $this->assertSame('admin', $user->role);
        $this->assertSame($oldPassword, $user->password);

        $this->actingAs($admin)->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->delete(route('users.destroy', $admin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_dapat_mengelola_kategori(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->get('/categories')->assertOk();

        $this->actingAs($admin)->post('/categories', [
            'name' => 'Teknologi',
            'description' => 'Buku teknologi informasi.',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Teknologi']);

        $category = Category::where('name', 'Teknologi')->firstOrFail();

        $this->actingAs($admin)->put(route('categories.update', $category), [
            'name' => 'Teknologi Informasi',
            'description' => 'Buku teknologi informasi dan komputer.',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Teknologi Informasi']);

        $this->actingAs($admin)->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_kategori_tidak_dapat_dihapus_jika_masih_memiliki_buku(): void
    {
        $admin = $this->makeUser('admin');
        $category = $this->makeCategory();
        $this->makeBook(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->delete(route('categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_petugas_tidak_dapat_mengakses_manajemen_user(): void
    {
        $petugas = $this->makeUser('petugas');

        $this->actingAs($petugas)->get('/users')->assertForbidden();
        $this->actingAs($petugas)->get('/users/create')->assertForbidden();
    }

    public function test_petugas_hanya_dapat_melihat_daftar_kategori(): void
    {
        $petugas = $this->makeUser('petugas');
        $category = $this->makeCategory();

        $this->actingAs($petugas)->get('/categories')->assertOk();
        $this->actingAs($petugas)->get('/categories/create')->assertForbidden();
        $this->actingAs($petugas)->get(route('categories.edit', $category))->assertForbidden();
        $this->actingAs($petugas)->post('/categories', ['name' => 'Baru'])->assertForbidden();
        $this->actingAs($petugas)->put(route('categories.update', $category), ['name' => 'Ubah'])->assertForbidden();
        $this->actingAs($petugas)->delete(route('categories.destroy', $category))->assertForbidden();
    }

    public function test_petugas_dapat_mengakses_modul_buku_anggota_dan_peminjaman(): void
    {
        $petugas = $this->makeUser('petugas');
        $book = $this->makeBook();
        $member = $this->makeMember();

        $this->actingAs($petugas)->get('/books')->assertOk();
        $this->actingAs($petugas)->get('/books/create')->assertOk();
        $this->actingAs($petugas)->get(route('books.show', $book))->assertOk();
        $this->actingAs($petugas)->get('/members')->assertOk();
        $this->actingAs($petugas)->get('/members/create')->assertOk();
        $this->actingAs($petugas)->get(route('members.show', $member))->assertOk();
        $this->actingAs($petugas)->get('/borrowings')->assertOk();
        $this->actingAs($petugas)->get('/borrowings/create')->assertOk();
    }

    public function test_crud_buku_berjalan_dan_validasinya(): void
    {
        $petugas = $this->makeUser('petugas');
        $category = $this->makeCategory();

        $this->actingAs($petugas)->post('/books', [
            'category_id' => $category->id,
            'code' => 'BK-100',
            'title' => 'Pemrograman Web',
            'author' => 'Budi Raharjo',
            'publisher' => 'Informatika',
            'publication_year' => 2022,
            'stock' => 4,
        ])->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('books', ['code' => 'BK-100', 'stock' => 4]);

        $book = Book::where('code', 'BK-100')->firstOrFail();

        $this->actingAs($petugas)->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('Pemrograman Web');

        $this->actingAs($petugas)->put(route('books.update', $book), [
            'category_id' => $category->id,
            'code' => 'BK-100',
            'title' => 'Pemrograman Web Lanjut',
            'author' => 'Budi Raharjo',
            'publisher' => 'Informatika',
            'publication_year' => 2023,
            'stock' => 6,
        ])->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Pemrograman Web Lanjut',
            'stock' => 6,
        ]);

        $this->actingAs($petugas)->post('/books', [
            'category_id' => $category->id,
            'code' => 'BK-101',
            'author' => 'Tanpa Judul',
            'publisher' => 'Informatika',
            'publication_year' => 2022,
            'stock' => 1,
        ])->assertSessionHasErrors('title');

        $this->assertDatabaseMissing('books', ['code' => 'BK-101']);

        $this->actingAs($petugas)->delete(route('books.destroy', $book))
            ->assertRedirect(route('books.index'));

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_crud_anggota_berjalan_dan_validasinya(): void
    {
        $petugas = $this->makeUser('petugas');

        $this->actingAs($petugas)->post('/members', [
            'member_code' => 'MBR-100',
            'name' => 'Rina Wulandari',
            'email' => 'rina@example.test',
            'phone' => '081200000001',
            'address' => 'Jl. Mawar No. 2',
        ])->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', ['member_code' => 'MBR-100']);

        $member = Member::where('member_code', 'MBR-100')->firstOrFail();

        $this->actingAs($petugas)->get(route('members.show', $member))
            ->assertOk()
            ->assertSee('Rina Wulandari');

        $this->actingAs($petugas)->put(route('members.update', $member), [
            'member_code' => 'MBR-100',
            'name' => 'Rina Wulandari Putri',
            'email' => 'rina@example.test',
            'phone' => '081200000002',
            'address' => 'Jl. Mawar No. 3',
        ])->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'name' => 'Rina Wulandari Putri',
            'phone' => '081200000002',
        ]);

        $this->actingAs($petugas)->post('/members', [
            'member_code' => 'MBR-101',
            'name' => 'Tanpa Alamat',
            'phone' => '081200000003',
        ])->assertSessionHasErrors('address');

        $this->assertDatabaseMissing('members', ['member_code' => 'MBR-101']);

        $this->actingAs($petugas)->delete(route('members.destroy', $member))
            ->assertRedirect(route('members.index'));

        $this->assertDatabaseMissing('members', ['id' => $member->id]);
    }

    public function test_buku_dan_anggota_yang_masih_dipinjam_tidak_dapat_dihapus(): void
    {
        $petugas = $this->makeUser('petugas');
        $book = $this->makeBook(['stock' => 2]);
        $member = $this->makeMember();

        $borrowing = Borrowing::create([
            'user_id' => $petugas->id,
            'member_id' => $member->id,
            'borrow_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'return_date' => null,
            'status' => 'borrowed',
        ]);
        $borrowing->details()->create(['book_id' => $book->id, 'quantity' => 1]);

        $this->actingAs($petugas)
            ->delete(route('books.destroy', $book))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('books', ['id' => $book->id]);

        $this->actingAs($petugas)
            ->delete(route('members.destroy', $member))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('members', ['id' => $member->id]);
    }

    public function test_transaksi_peminjaman_menyimpan_data_dengan_benar(): void
    {
        $petugas = $this->makeUser('petugas');
        $member = $this->makeMember();
        $bookSatu = $this->makeBook(['stock' => 5]);
        $bookDua = $this->makeBook(['stock' => 4]);

        $response = $this->actingAs($petugas)->post('/borrowings', [
            'member_id' => $member->id,
            'borrow_date' => '2026-11-30',
            'books' => [
                ['book_id' => $bookSatu->id, 'quantity' => 2],
                ['book_id' => $bookDua->id, 'quantity' => 1],
            ],
        ]);

        $borrowing = Borrowing::firstOrFail();

        $response->assertRedirect(route('borrowings.show', $borrowing));

        $this->assertSame($petugas->id, $borrowing->user_id);
        $this->assertSame($member->id, $borrowing->member_id);
        $this->assertSame('borrowed', $borrowing->status);
        $this->assertSame('2026-11-30', $borrowing->borrow_date->format('Y-m-d'));
        $this->assertSame('2026-12-07', $borrowing->due_date->format('Y-m-d'));
        $this->assertNull($borrowing->return_date);
        $this->assertCount(2, $borrowing->details);
        $this->assertDatabaseHas('borrowing_details', [
            'borrowing_id' => $borrowing->id,
            'book_id' => $bookSatu->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('borrowing_details', [
            'borrowing_id' => $borrowing->id,
            'book_id' => $bookDua->id,
            'quantity' => 1,
        ]);
        $this->assertSame(3, $bookSatu->fresh()->stock);
        $this->assertSame(3, $bookDua->fresh()->stock);

        $this->actingAs($petugas)
            ->get(route('borrowings.show', $borrowing))
            ->assertOk()
            ->assertSee($member->name)
            ->assertSee($bookSatu->title);
    }

    public function test_peminjaman_menolak_stok_yang_tidak_cukup(): void
    {
        $petugas = $this->makeUser('petugas');
        $member = $this->makeMember();
        $book = $this->makeBook(['stock' => 1]);

        $this->actingAs($petugas)->post('/borrowings', [
            'member_id' => $member->id,
            'borrow_date' => '2026-11-30',
            'books' => [
                ['book_id' => $book->id, 'quantity' => 2],
            ],
        ])->assertSessionHasErrors('books');

        $this->assertDatabaseCount('borrowings', 0);
        $this->assertSame(1, $book->fresh()->stock);
    }

    public function test_peminjaman_menggabungkan_buku_duplikat(): void
    {
        $petugas = $this->makeUser('petugas');
        $member = $this->makeMember();
        $book = $this->makeBook(['stock' => 3]);

        $this->actingAs($petugas)->post('/borrowings', [
            'member_id' => $member->id,
            'borrow_date' => '2026-11-30',
            'books' => [
                ['book_id' => $book->id, 'quantity' => 1],
                ['book_id' => $book->id, 'quantity' => 2],
            ],
        ])->assertRedirect();

        $borrowing = Borrowing::firstOrFail();

        $this->assertCount(1, $borrowing->details);
        $this->assertSame(3, $borrowing->details->first()->quantity);
        $this->assertSame(0, $book->fresh()->stock);
    }

    public function test_pengembalian_mengubah_status_dan_mengembalikan_stok(): void
    {
        $petugas = $this->makeUser('petugas');
        $member = $this->makeMember();
        $book = $this->makeBook(['stock' => 5]);

        $this->actingAs($petugas)->post('/borrowings', [
            'member_id' => $member->id,
            'borrow_date' => now()->toDateString(),
            'books' => [
                ['book_id' => $book->id, 'quantity' => 2],
            ],
        ]);

        $borrowing = Borrowing::firstOrFail();
        $this->assertSame(3, $book->fresh()->stock);

        $this->actingAs($petugas)
            ->patch(route('borrowings.return', $borrowing))
            ->assertRedirect(route('borrowings.show', $borrowing));

        $borrowing->refresh();
        $this->assertSame('returned', $borrowing->status);
        $this->assertSame(now()->toDateString(), $borrowing->return_date->format('Y-m-d'));
        $this->assertSame(5, $book->fresh()->stock);

        $this->actingAs($petugas)
            ->patch(route('borrowings.return', $borrowing))
            ->assertSessionHasErrors('borrowing');

        $this->assertSame('returned', $borrowing->fresh()->status);
        $this->assertSame(5, $book->fresh()->stock);
    }

    public function test_semua_halaman_utama_dapat_dibuka_sesuai_role(): void
    {
        $admin = $this->makeUser('admin');
        $petugas = $this->makeUser('petugas');
        $category = $this->makeCategory();
        $book = $this->makeBook(['category_id' => $category->id]);
        $member = $this->makeMember();
        $borrowing = Borrowing::create([
            'user_id' => $admin->id,
            'member_id' => $member->id,
            'borrow_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'return_date' => null,
            'status' => 'borrowed',
        ]);
        $borrowing->details()->create(['book_id' => $book->id, 'quantity' => 1]);

        $halamanAdmin = [
            '/dashboard',
            '/users',
            '/users/create',
            route('users.edit', $admin),
            '/categories',
            '/categories/create',
            route('categories.edit', $category),
            '/books',
            '/books/create',
            route('books.show', $book),
            route('books.edit', $book),
            '/members',
            '/members/create',
            route('members.show', $member),
            route('members.edit', $member),
            '/borrowings',
            '/borrowings/create',
            route('borrowings.show', $borrowing),
        ];

        foreach ($halamanAdmin as $halaman) {
            $this->actingAs($admin)->get($halaman)->assertOk();
        }

        $halamanPetugas = [
            '/dashboard',
            '/categories',
            '/books',
            '/books/create',
            route('books.show', $book),
            route('books.edit', $book),
            '/members',
            '/members/create',
            route('members.show', $member),
            route('members.edit', $member),
            '/borrowings',
            '/borrowings/create',
            route('borrowings.show', $borrowing),
        ];

        foreach ($halamanPetugas as $halaman) {
            $this->actingAs($petugas)->get($halaman)->assertOk();
        }
    }

    public function test_dashboard_menampilkan_statistik_yang_akurat(): void
    {
        $admin = $this->makeUser('admin');
        $bookSatu = $this->makeBook(['stock' => 3]);
        $bookDua = $this->makeBook(['stock' => 4]);
        $memberSatu = $this->makeMember();
        $memberDua = $this->makeMember();

        $active = Borrowing::create([
            'user_id' => $admin->id,
            'member_id' => $memberSatu->id,
            'borrow_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'return_date' => null,
            'status' => 'borrowed',
        ]);
        $active->details()->createMany([
            ['book_id' => $bookSatu->id, 'quantity' => 1],
            ['book_id' => $bookDua->id, 'quantity' => 2],
        ]);

        $returned = Borrowing::create([
            'user_id' => $admin->id,
            'member_id' => $memberDua->id,
            'borrow_date' => now()->subDays(10)->toDateString(),
            'due_date' => now()->subDays(3)->toDateString(),
            'return_date' => now()->subDays(5)->toDateString(),
            'status' => 'returned',
        ]);
        $returned->details()->create(['book_id' => $bookSatu->id, 'quantity' => 1]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $response->assertSeeText('Jumlah Judul Buku');
        $response->assertSeeText('Jumlah Stok Buku');
        $response->assertSeeText('Jumlah Member');
        $response->assertSeeText('Sedang Dipinjam');

        $this->assertEquals(2, $response->viewData('totalTitles'));
        $this->assertEquals(7, $response->viewData('totalStock'));
        $this->assertEquals(2, $response->viewData('totalMembers'));
        $this->assertEquals(1, $response->viewData('activeBorrowings'));
        $this->assertEquals(3, $response->viewData('activeCopies'));
    }
}
