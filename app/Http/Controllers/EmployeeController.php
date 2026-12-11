<?php

namespace App\Http\Controllers;

use App\Models\Employees;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            'job_description' => ['required', 'string', 'max:255'],
            'cnum' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
        ]);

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
        abort_if(! DB::table('Employees')->where('id', $id)->exists(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'job_description' => ['required', 'string', 'max:255'],
            'cnum' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:60'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        DB::table('Employees')->where('id', $id)->update($data + ['updated_at' => now()]);

        return redirect()->route('employees.index')->with('status', "บันทึกข้อมูลของ {$data['name']} แล้ว");
    }

    public function destroy($id)
    {
        $employee = DB::table('Employees')->where('id', $id)->first();
        abort_if(! $employee, 404);

        DB::table('Employees')->where('id', $id)->delete();

        return redirect()->route('employees.index')->with('status', "ลบ {$employee->name} แล้ว");
    }

    public function pdf()
    {
        $employees = DB::table('Employees')->orderBy('name')->get();

        $html = view('Employees.Pdf', compact('employees'))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'garuda',
            'tempDir' => storage_path('app/mpdf'),
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('employees.pdf', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="employees.pdf"');
    }
}
