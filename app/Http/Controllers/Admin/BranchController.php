<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\User;
use App\Mail\NewBranchWelcomeEmail; // YENİ: Oluşturduğumuz mail sınıfını dahil ettik.
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail; // YENİ: Laravel'in Mail gönderme servisini dahil ettik.
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class BranchController extends Controller
{
    /**
     * Tüm şubeleri listeler.
     */
    public function index()
    {
        $branches = Branch::with('user')->latest()->paginate(15);
        return view('admin.branches.index', compact('branches'));
    }

    /**
     * Yeni şube oluşturma formunu gösterir.
     */
    public function create()
    {
        return view('admin.branches.create');
    }

    /**
     * Yeni şube ve ona bağlı kullanıcıyı veritabanına kaydeder VE mail gönderir.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // YENİ: Şifreyi hash'lemeden önce düz metin halini bir değişkende saklıyoruz.
        $plainPassword = $request->password;

        $user = User::create([
            'name' => $request->contact_person,
            'email' => $request->email,
            'password' => Hash::make($plainPassword),
            'role' => 'sube',
        ]);

        $branch = Branch::create([
            'name' => $request->name,
            'contact_person' => $request->contact_person,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'user_id' => $user->id,
        ]);

        // Kullanıcıyı oluşturduktan sonra, branch_id'sini de güncelleyelim.
        $user->branch_id = $branch->id;
        $user->save();

        // YENİ: Mail Gönderme İşlemi
        // Yeni oluşturulan kullanıcının e-posta adresine,
        // NewBranchWelcomeEmail mektubunu, kullanıcı bilgileri ve düz metin şifresiyle gönder.
        Mail::to($user->email)->send(new NewBranchWelcomeEmail($user, $plainPassword));

        return redirect()->route('admin.branches.index')->with('success', __('Yeni şube başarıyla eklendi.'));
    }

    /**
     * Belirtilen şubeyi düzenleme formunu gösterir.
     */
    public function edit(Branch $branch)
    {
        return view('admin.branches.edit', compact('branch'));
    }

    /**
     * Şube bilgilerini günceller.
     */
    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:255'],
        ]);

        $branch->update($request->all());

        if ($branch->user) {
            $branch->user->name = $request->contact_person;
            $branch->user->save();
        }

        return redirect()->route('admin.branches.index')->with('success', __('Şube başarıyla güncellendi.'));
    }

    /**
     * Belirtilen şubeyi ve bağlı kullanıcısını siler.
     */
    public function destroy(Branch $branch)
    {
        if ($branch->user) {
            $branch->user->delete();
        }

        $branch->delete();

        return redirect()->route('admin.branches.index')->with('success', __('Şube başarıyla silindi.'));
    }
}