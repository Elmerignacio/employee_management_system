<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Government;
use App\Models\SocialMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ── Auth ──────────────────────────────────────────────────────────────────

    public function login_index()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login_index');
    }

    public function login_post(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid email or password. Please try again.');
        }

        $plainPassword = $request->password;
        $authenticated = false;

        // Check if stored password is already a bcrypt/argon hash
        $isBcrypt = str_starts_with($user->password, '$2y$') || str_starts_with($user->password, '$2a$');
        $isArgon   = str_starts_with($user->password, '$argon');

        if ($isBcrypt || $isArgon) {
            // Standard Laravel hash check
            $authenticated = Hash::check($plainPassword, $user->password);
        } else {
            // Plain text or legacy hash (MD5, SHA1, SHA256) — compare directly
            $authenticated = $user->password === $plainPassword
                || $user->password === md5($plainPassword)
                || $user->password === sha1($plainPassword)
                || $user->password === hash('sha256', $plainPassword);
        }

        if (!$authenticated) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid email or password. Please try again.');
        }

        // Auto-encrypt: upgrade password to bcrypt right away
        if (!$isBcrypt && !$isArgon) {
            // Temporarily disable the 'hashed' cast to avoid double-hashing
            $user->timestamps = false;
            \Illuminate\Support\Facades\DB::table('users')
                ->where('id', $user->id)
                ->update(['password' => Hash::make($plainPassword)]);
            $user->timestamps = true;
        }

        // Log the user in
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // ── Dashboard ─────────────────────────────────────────────────────────────

    public function dashboard_index()
    {
        return view('admin.dashboard_index', [
            'totalEmployees'   => Employee::count(),
            'totalDepartments' => Department::count(),
            'totalDesignations'=> Designation::count(),
            'lowStockCount'    => 0,
            'recentEmployees'  => Employee::with(['department', 'designation'])->latest()->take(5)->get(),
        ]);
    }

    public function department_index()
    {
        $departments = Department::latest()->get();
        return view('admin.department_index', compact('departments'));
    }

    public function department_store(Request $request)
    {
        $request->validate([
            'department' => 'required|string|max:255|unique:departments,department',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:Active,Inactive',
        ]);

        Department::create([
            'department' => $request->department,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Department added successfully.'
        ]);
    }

    public function department_update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $request->validate([
            'department' => 'required|string|max:255|unique:departments,department,' . $id . ',department_id',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:Active,Inactive',
        ]);

        $department->update([
            'department'  => $request->department,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Department updated successfully.']);
    }

    public function department_destroy($id)
    {
        Department::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Department deleted successfully.']);
    }

    public function department_template()
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="department_template.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'description']);
            fputcsv($handle, ['Engineering', 'Software development team']);
            fputcsv($handle, ['Human Resources', 'HR and recruitment']);
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function department_import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file   = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');

        // Skip header row
        $header = fgetcsv($handle);

        $imported = 0;
        $skipped  = 0;
        $errors   = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 1 || empty(trim($row[0]))) continue;

            $name        = trim($row[0]);
            $description = isset($row[1]) ? trim($row[1]) : null;
            $status      = 'Active';

            if (Department::where('department', $name)->exists()) {
                $skipped++;
                continue;
            }

            Department::create([
                'department'  => $name,
                'description' => $description,
                'status'      => $status,
            ]);
            $imported++;
        }

        fclose($handle);

        return response()->json([
            'success'  => true,
            'message'  => "Import complete: {$imported} added, {$skipped} skipped (duplicates).",
            'imported' => $imported,
            'skipped'  => $skipped,
        ]);
    }

    public function designation_index()
    {
        $designations = Designation::latest()->get();
        return view('admin.designation_index', compact('designations'));
    }

    public function designation_store(Request $request)
    {
        $request->validate([
            'designation' => 'required|string|max:255|unique:designations,designation',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:Active,Inactive',
        ]);

        $designation = Designation::create([
            'designation' => $request->designation,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Designation added successfully.',
            'id'      => $designation->designation_id,
        ]);
    }

    public function designation_update(Request $request, $id)
    {
        $designation = Designation::findOrFail($id);

        $request->validate([
            'designation' => 'required|string|max:255|unique:designations,designation,' . $id . ',designation_id',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:Active,Inactive',
        ]);

        $designation->update([
            'designation' => $request->designation,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Designation updated successfully.']);
    }

    public function designation_destroy($id)
    {
        Designation::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Designation deleted successfully.']);
    }

    public function designation_template()
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="designation_template.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['name', 'description']);
            fputcsv($handle, ['Senior Developer', 'Leads development of core features']);
            fputcsv($handle, ['HR Manager', 'Oversees recruitment and employee relations']);
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function designation_import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $handle   = fopen($request->file('file')->getRealPath(), 'r');
        fgetcsv($handle); // skip header

        $imported = 0;
        $skipped  = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (empty(trim($row[0] ?? ''))) continue;

            $name        = trim($row[0]);
            $description = isset($row[1]) ? trim($row[1]) : null;

            if (Designation::where('designation', $name)->exists()) {
                $skipped++;
                continue;
            }

            Designation::create([
                'designation' => $name,
                'description' => $description,
                'status'      => 'Active',
            ]);
            $imported++;
        }

        fclose($handle);

        return response()->json([
            'success'  => true,
            'message'  => "Import complete: {$imported} added, {$skipped} skipped (duplicates).",
            'imported' => $imported,
            'skipped'  => $skipped,
        ]);
    }

    public function employee_index()
    {
        $departments  = Department::all();
        $designations = Designation::all();
        $employees    = Employee::with(['department', 'designation', 'government', 'socialMedia'])->latest()->get();
        return view('admin.employee_index', compact('departments', 'designations', 'employees'));
    }

    public function employee_next_code()
    {
        return response()->json(['code' => Employee::generateCode()]);
    }

    public function employee_store(Request $request)
    {
        $request->validate([
            'first_name'             => 'required|string|max:255',
            'last_name'              => 'required|string|max:255',
            'middle_name'            => 'required|string|max:255',
            'gender'                 => 'required|string',
            'age'                    => 'required|integer|min:0',
            'provincial_address'     => 'required|string|max:255',
            'zip_code'               => 'required|string|max:20',
            'educational_attainment' => 'required|string|max:255',
            'course'                 => 'required|string|max:255',
            'department_id'          => 'required|exists:departments,department_id',
            'designation_id'         => 'required|exists:designations,designation_id',
            'employee_status'        => 'required|string',
            'hired_date'             => 'required|date',
            'salary_rate_daily'      => 'required|numeric|min:0',
            'profile_picture'        => 'nullable|image|max:2048',
        ]);

        // Profile picture
        $picturePath = null;
        if ($request->hasFile('profile_picture')) {
            $picturePath = $request->file('profile_picture')
                ->store('profile_picture', 'public');
        }

        // Social media
        $social = SocialMedia::create([
            'facebook_url' => $request->facebook_url,
            'twitter_url'  => $request->twitter_url,
            'skype_url'    => $request->skype_url,
            'gmail_url'    => $request->gmail_url,
        ]);

        $government = Government::create([
            'sss_number'        => $request->sss_number,
            'philhealth_number' => $request->philhealth_number,
            'tin_number'        => $request->tin_number,
            'pag_ibig_number'   => $request->pag_ibig_number,
            'atm_number'        => $request->atm_number,
        ]);

        $employee = Employee::create([
            'employee_code'          => Employee::generateCode(),
            'department_id'          => $request->department_id,
            'designation_id'         => $request->designation_id,
            'government_id'          => $government->government_id,
            'social_media_id'        => $social->social_media_id,
            'profile_picture'        => $picturePath,
            'first_name'             => $request->first_name,
            'last_name'              => $request->last_name,
            'middle_name'            => $request->middle_name,
            'nick_name'              => $request->nick_name,
            'age'                    => $request->age,
            'gender'                 => $request->gender,
            'email_address'          => $request->email_address,
            'provincial_address'     => $request->provincial_address,
            'zip_code'               => $request->zip_code,
            'contact_number'         => $request->contact_number,
            'birth_date'             => $request->birth_date,
            'birth_place'            => $request->birth_place,
            'educational_attainment' => $request->educational_attainment,
            'course'                 => $request->course,
            'hired_date'             => $request->hired_date,
            'regulation_date'        => $request->regulation_date,
            'resign_date'            => $request->resign_date,
            'employee_status'        => $request->employee_status,
            'salary_rate_daily'      => $request->salary_rate_daily,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Employee added successfully.',
            'id'      => $employee->employee_id,
            'code'    => $employee->employee_code,
        ]);
    }

    public function employee_update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'first_name'             => 'required|string|max:255',
            'last_name'              => 'required|string|max:255',
            'middle_name'            => 'nullable|string|max:255',
            'gender'                 => 'required|string',
            'age'                    => 'required|integer|min:0',
            'provincial_address'     => 'required|string|max:255',
            'zip_code'               => 'required|string|max:20',
            'educational_attainment' => 'required|string|max:255',
            'course'                 => 'required|string|max:255',
            'department_id'          => 'required|exists:departments,department_id',
            'designation_id'         => 'required|exists:designations,designation_id',
            'employee_status'        => 'required|string',
            'hired_date'             => 'required|date',
            'salary_rate_daily'      => 'required|numeric|min:0',
            'profile_picture'        => 'nullable|image|max:2048',
        ]);

        // Profile picture
        $picturePath = $employee->profile_picture;
        if ($request->hasFile('profile_picture')) {
            // Delete old file
            if ($picturePath && \Storage::disk('public')->exists($picturePath)) {
                \Storage::disk('public')->delete($picturePath);
            }
            $picturePath = $request->file('profile_picture')
                ->store('profile_picture', 'public');
        }

        $employee->update([
            'profile_picture'        => $picturePath,
            'department_id'          => $request->department_id,
            'designation_id'         => $request->designation_id,
            'first_name'             => $request->first_name,
            'last_name'              => $request->last_name,
            'middle_name'            => $request->middle_name,
            'nick_name'              => $request->nick_name,
            'age'                    => $request->age,
            'gender'                 => $request->gender,
            'email_address'          => $request->email_address,
            'provincial_address'     => $request->provincial_address,
            'zip_code'               => $request->zip_code,
            'contact_number'         => $request->contact_number,
            'birth_date'             => $request->birth_date,
            'birth_place'            => $request->birth_place,
            'educational_attainment' => $request->educational_attainment,
            'course'                 => $request->course,
            'hired_date'             => $request->hired_date,
            'regulation_date'        => $request->regulation_date,
            'resign_date'            => $request->resign_date,
            'employee_status'        => $request->employee_status,
            'salary_rate_daily'      => $request->salary_rate_daily,
        ]);

        // Government
        if ($employee->government) {
            $employee->government->update([
                'sss_number'        => $request->sss_number,
                'philhealth_number' => $request->philhealth_number,
                'tin_number'        => $request->tin_number,
                'pag_ibig_number'   => $request->pag_ibig_number,
                'atm_number'        => $request->atm_number,
            ]);
        }

        // Social media
        if ($employee->socialMedia) {
            $employee->socialMedia->update([
                'facebook_url' => $request->facebook_url,
                'twitter_url'  => $request->twitter_url,
                'skype_url'    => $request->skype_url,
                'gmail_url'    => $request->gmail_url,
            ]);
        } else {
            $social = SocialMedia::create([
                'facebook_url' => $request->facebook_url,
                'twitter_url'  => $request->twitter_url,
                'skype_url'    => $request->skype_url,
                'gmail_url'    => $request->gmail_url,
            ]);
            $employee->update(['social_media_id' => $social->social_media_id]);
        }

        return response()->json(['success' => true, 'message' => 'Employee updated successfully.']);
    }

    public function employee_destroy($id)
    {
        $employee = Employee::findOrFail($id);
        if ($employee->government) $employee->government->delete();
        $employee->delete();
        return response()->json(['success' => true, 'message' => 'Employee deleted successfully.']);
    }

    public function employee_template()
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="employee_template.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'last_name', 'first_name', 'middle_name', 'nick_name',
                'gender', 'age', 'birth_date', 'birth_place',
                'contact_number', 'department', 'designation',
                'email_address', 'provincial_address', 'zip_code',
                'employee_status', 'hired_date', 'regulation_date', 'resign_date',
                'salary_rate_daily', 'educational_attainment', 'course',
                'sss_number', 'philhealth_number', 'tin_number', 'pag_ibig_number', 'atm_number',
            ]);
            fputcsv($handle, [
                'Dela Cruz', 'Juan', 'Santos', 'JD',
                'Male', '30', '1994-01-15', 'Manila',
                '09171234567', 'Engineering', 'Senior Developer',
                'juan@example.com', '123 Main St, Manila', '1000',
                'Regular', '2024-01-01', '', '',
                '600.00', 'College Graduate', 'BSIT',
                '34-1234567-8', '12-123456789-0', '123-456-789-000', '1234-5678-9012', '1234567890123456',
            ]);
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function employee_import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($handle); // skip header

        $imported = 0;
        $skipped  = 0;
        $errors   = [];

        while (($row = fgetcsv($handle)) !== false) {
            // Map by index: last_name(0) first_name(1) middle_name(2) nick_name(3)
            // gender(4) age(5) birth_date(6) birth_place(7) contact_number(8)
            // department(9) designation(10) email_address(11) provincial_address(12) zip_code(13)
            // employee_status(14) hired_date(15) regulation_date(16) resign_date(17)
            // salary_rate_daily(18) educational_attainment(19) course(20)
            // sss(21) philhealth(22) tin(23) pagibig(24) atm(25)

            $lastName  = trim($row[0] ?? '');
            $firstName = trim($row[1] ?? '');
            if (empty($lastName) || empty($firstName)) continue;

            $deptName  = trim($row[9] ?? '');
            $desigName = trim($row[10] ?? '');

            $dept  = Department::where('department', $deptName)->first();
            $desig = Designation::where('designation', $desigName)->first();

            if (!$dept || !$desig) {
                $skipped++;
                $errors[] = "Row skipped ({$lastName}, {$firstName}): department or designation not found.";
                continue;
            }

            $government = Government::create([
                'sss_number'        => trim($row[21] ?? '') ?: null,
                'philhealth_number' => trim($row[22] ?? '') ?: null,
                'tin_number'        => trim($row[23] ?? '') ?: null,
                'pag_ibig_number'   => trim($row[24] ?? '') ?: null,
                'atm_number'        => trim($row[25] ?? '') ?: null,
            ]);

            Employee::create([
                'employee_code'          => Employee::generateCode(),
                'department_id'          => $dept->department_id,
                'designation_id'         => $desig->designation_id,
                'government_id'          => $government->government_id,
                'last_name'              => $lastName,
                'first_name'             => $firstName,
                'middle_name'            => trim($row[2] ?? '') ?: '',
                'nick_name'              => trim($row[3] ?? '') ?: null,
                'gender'                 => trim($row[4] ?? '') ?: 'Male',
                'age'                    => (int) ($row[5] ?? 0),
                'birth_date'             => !empty(trim($row[6] ?? '')) ? trim($row[6]) : null,
                'birth_place'            => trim($row[7] ?? '') ?: null,
                'contact_number'         => trim($row[8] ?? '') ?: null,
                'email_address'          => trim($row[11] ?? '') ?: null,
                'provincial_address'     => trim($row[12] ?? '') ?: '',
                'zip_code'               => trim($row[13] ?? '') ?: '',
                'employee_status'        => trim($row[14] ?? '') ?: 'Regular',
                'hired_date'             => trim($row[15] ?? '') ?: now()->toDateString(),
                'regulation_date'        => !empty(trim($row[16] ?? '')) ? trim($row[16]) : null,
                'resign_date'            => !empty(trim($row[17] ?? '')) ? trim($row[17]) : null,
                'salary_rate_daily'      => (float) ($row[18] ?? 0),
                'educational_attainment' => trim($row[19] ?? '') ?: '',
                'course'                 => trim($row[20] ?? '') ?: '',
            ]);

            $imported++;
        }

        fclose($handle);

        $message = "Import complete: {$imported} added, {$skipped} skipped.";
        if (!empty($errors)) {
            $message .= ' Errors: ' . implode(' | ', array_slice($errors, 0, 3));
        }

        return response()->json([
            'success'  => true,
            'message'  => $message,
            'imported' => $imported,
            'skipped'  => $skipped,
        ]);
    }
}
