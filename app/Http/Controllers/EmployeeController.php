<?php

namespace App\Http\Controllers;

use App\Models\Employees;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = DB::table('Employees')->get();

        return view('Employees.Index', compact('employees'));
    }

    // เปิดหน้าฟอร์มว่าง (GET /employees/create)
    public function create()
    {
        return view('Employees.Create');
    }

    // รับข้อมูลจากฟอร์มแล้วบันทึก (POST /employees)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'job_description' => ['required', 'string', 'max:255'],
            'cnum' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $data['photo'] = $request->hasFile('photo')
            ? $request->file('photo')->store('employees', 'public')
            : null;

        DB::table('Employees')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('employees.index')->with('status', "เพิ่ม {$data['name']} แล้ว");
    }

    public function edit(Request $request, $id)
    {
        $employee = DB::table('Employees')->where('id', $id)->first();
        abort_if(! $employee, 404);

        return view('Employees.Edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        $employee = DB::table('Employees')->where('id', $id)->first();
        abort_if(! $employee, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'job_description' => ['required', 'string', 'max:255'],
            'cnum' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        if ($request->hasFile('photo')) {
            // มีรูปใหม่ → ลบรูปเก่าทิ้ง แล้วบันทึกรูปใหม่
            if ($employee->photo) {
                Storage::disk('public')->delete($employee->photo);
            }
            $data['photo'] = $request->file('photo')->store('employees', 'public');
        } else {
            // ไม่ได้เลือกรูปใหม่ → ไม่แตะคอลัมน์ photo (รูปเดิมยังอยู่)
            unset($data['photo']);
        }

        DB::table('Employees')->where('id', $id)->update($data + ['updated_at' => now()]);

        return redirect()->route('employees.index')->with('status', "บันทึกข้อมูลของ {$data['name']} แล้ว");
    }

    public function destroy($id)
    {
        $employee = DB::table('Employees')->where('id', $id)->first();
        abort_if(! $employee, 404);

        // ลบไฟล์รูปด้วย ไม่งั้นไฟล์จะค้างอยู่ในโฟลเดอร์
        if ($employee->photo) {
            Storage::disk('public')->delete($employee->photo);
        }

        DB::table('Employees')->where('id', $id)->delete();

        return redirect()->route('employees.index')->with('status', "ลบ {$employee->name} แล้ว");
    }

    public function pdf()
    {
        $employees = DB::table('Employees')->orderBy('name')->get();

        $html = view('Employees.Pdf', compact('employees'))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L', // L = แนวนอน (Landscape) พอใส่ 6 คอลัมน์รวมรูป
            'default_font' => 'garuda',
            'tempDir' => storage_path('app/mpdf'),
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('employees.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="employees.pdf"');
    }
}
