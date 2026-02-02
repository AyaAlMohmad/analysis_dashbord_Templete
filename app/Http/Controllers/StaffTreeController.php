<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StaffTree;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StaffTreeController extends Controller
{
    protected $reportView = 'staff_tree.index';

    /**
     * التحقق من الصلاحية مع رسالة خطأ مخصصة
     */
    private function checkPermission($permission, $message = 'ليس لديك صلاحية للقيام بهذا الإجراء')
    {
        if (!auth()->user()->userCan($permission)) {
            // إذا كان عنده صلاحية عرض على الأقل، اظهر له رسالة لطيفة
            if (auth()->user()->userCan('view_staff_tree')) {
                return redirect()->route('admin.staff-tree.index')
                    ->with('error', $message);
            }
            abort(403, $message);
        }
        return null;
    }

    /**
     * عرض شجرة الموظفين لجميع المشاريع
     */
    public function index(Request $request)
    {
        if (!auth()->user()->userCan('view_staff_tree')) {
            abort(403, 'ليس لديك صلاحية لعرض شجرة الموظفين');
        }

        // جلب البيانات من قاعدة البيانات المحلية
        $projects = ['jeddah', 'albashaer', 'dhahran', 'alfursan'];
        $staffTrees = [];

        foreach ($projects as $project) {
            $staffTrees[$project] = $this->getStaffTreeByProject($project);
        }

        // تمرير صلاحيات المستخدم للـ view
        $userPermissions = [
            'can_create' => auth()->user()->userCan('create_staff'),
            'can_edit' => auth()->user()->userCan('edit_staff'),
            'can_delete' => auth()->user()->userCan('delete_staff'),
        ];

        return view($this->reportView, [
            'jeddahStaffTree' => $staffTrees['jeddah'],
            'albashaerStaffTree' => $staffTrees['albashaer'],
            'dhahranStaffTree' => $staffTrees['dhahran'],
            'alfursanStaffTree' => $staffTrees['alfursan'],
            'userPermissions' => $userPermissions,
        ]);
    }

    /**
     * عرض نموذج إضافة موظف جديد
     */
    public function create()
    {
        $error = $this->checkPermission('create_staff', 'ليس لديك صلاحية لإضافة موظفين');
        if ($error) return $error;

        // جلب المديرين النشطين لعرضهم في القائمة
        $managers = StaffTree::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('staff_tree.create', compact('managers'));
    }

    /**
     * حفظ الموظف الجديد
     */
    public function store(Request $request)
    {
        $error = $this->checkPermission('create_staff', 'ليس لديك صلاحية لإضافة موظفين');
        if ($error) return $error;

        // التحقق من البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'project' => 'required|string|max:255',
            'manager_id' => 'nullable|exists:staff_tree,id',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        try {
            // إنشاء الموظف الجديد
            StaffTree::create([
                'name' => $request->name,
                'position' => $request->position,
                'department' => $request->department,
                'project' => $request->project,
                'manager_id' => $request->manager_id,
                'email' => $request->email,
                'phone' => $request->phone,
                'is_active' => $request->is_active ?? true,
                'sort_order' => $request->sort_order ?? 0,
            ]);

            return redirect()->route('admin.staff-tree.index')
                ->with('success', 'تم إضافة الموظف بنجاح');

        } catch (\Exception $e) {
            Log::error('Error creating staff: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء إضافة الموظف: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * عرض نموذج تعديل موظف
     */
    public function edit($id)
    {
        $error = $this->checkPermission('edit_staff', 'ليس لديك صلاحية لتعديل بيانات الموظفين');
        if ($error) return $error;

        // البحث عن الموظف
        $employee = StaffTree::findOrFail($id);

        // جلب المديرين (جميع الموظفين النشطين عدا الموظف الحالي)
        $managers = StaffTree::where('is_active', true)
            ->where('id', '!=', $id) // استثناء الموظف الحالي
            ->orderBy('name')
            ->get();

        return view('staff_tree.edit', compact('employee', 'managers'));
    }

    /**
     * تحديث بيانات الموظف
     */
    public function update(Request $request, $id)
    {
        $error = $this->checkPermission('edit_staff', 'ليس لديك صلاحية لتعديل بيانات الموظفين');
        if ($error) return $error;

        // التحقق من البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'project' => 'required|string|max:255',
            'manager_id' => 'nullable|exists:staff_tree,id',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        try {
            // البحث عن الموظف
            $employee = StaffTree::findOrFail($id);

            // منع التحديث إذا كان المدير هو نفس الموظف
            if ($request->manager_id == $id) {
                return redirect()->back()
                    ->with('error', 'لا يمكن أن يكون الموظف مديراً لنفسه')
                    ->withInput();
            }

            // تحديث البيانات
            $employee->update([
                'name' => $request->name,
                'position' => $request->position,
                'department' => $request->department,
                'project' => $request->project,
                'manager_id' => $request->manager_id,
                'email' => $request->email,
                'phone' => $request->phone,
                'is_active' => $request->is_active ?? true,
                'sort_order' => $request->sort_order ?? 0,
            ]);

            return redirect()->route('admin.staff-tree.index')
                ->with('success', 'تم تحديث بيانات الموظف بنجاح');

        } catch (\Exception $e) {
            Log::error('Error updating staff: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تحديث البيانات: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * حذف موظف
     */
    public function destroy($id)
    {
        $error = $this->checkPermission('delete_staff', 'ليس لديك صلاحية لحذف الموظفين');
        if ($error) return $error;

        try {
            // البحث عن الموظف
            $employee = StaffTree::findOrFail($id);

            // تحويل الموظفين التابعين لمدير آخر (جعلهم بدون مدير)
            StaffTree::where('manager_id', $id)
                ->update(['manager_id' => null]);

            // حذف الموظف
            $employee->delete();

            return redirect()->route('admin.staff-tree.index')
                ->with('success', 'تم حذف الموظف بنجاح');

        } catch (\Exception $e) {
            Log::error('Error deleting staff: ' . $e->getMessage());
            
            return redirect()->route('admin.staff-tree.index')
                ->with('error', 'حدث خطأ أثناء حذف الموظف: ' . $e->getMessage());
        }
    }

    /**
     * جلب بيانات شجرة الموظفين لمشروع معين
     */
    private function getStaffTreeByProject($project)
    {
        try {
            $employees = StaffTree::where('project', $project)
                ->where('is_active', true)
                ->with('manager')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            // إذا ما في موظفين، رجع مصفوفة فاضية
            if ($employees->isEmpty()) {
                return [
                    'status' => true,
                    'data' => [
                        'manager' => '',
                        'manager_title' => '',
                        'service_title' => 'خدمات ' . $this->getProjectName($project),
                        'total_employees' => 0,
                        'employees' => [],
                        'positions' => [],
                        'departments' => [],
                        'employees_data' => []
                    ]
                ];
            }

            // استخراج المدير (الموظف بدون مدير أو أول موظف)
            $manager = $employees->where('manager_id', null)->first() ?? $employees->first();

            return [
                'status' => true,
                'data' => [
                    'manager' => $manager->name,
                    'manager_title' => $manager->position,
                    'service_title' => 'خدمات ' . $this->getProjectName($project),
                    'total_employees' => $employees->count(),
                    'employees' => $employees->take(10)->pluck('name')->toArray(), // أول 10 موظفين
                    'positions' => $this->groupByPosition($employees),
                    'departments' => $employees->pluck('department')->unique()->values()->toArray(),
                    'employees_data' => $employees // البيانات الكاملة للعرض والأزرار
                ]
            ];

        } catch (\Exception $e) {
            Log::error("Error getting staff tree for project {$project}: " . $e->getMessage());

            return [
                'status' => false,
                'message' => 'فشل في جلب بيانات شجرة الموظفين',
                'data' => []
            ];
        }
    }

    /**
     * تجميع الموظفين حسب المنصب
     */
    private function groupByPosition($employees)
    {
        return $employees->groupBy('position')
            ->map(function ($group) {
                return $group->map(function ($employee) {
                    return [
                        'id' => $employee->id,
                        'name' => $employee->name,
                        'position' => $employee->position,
                        'department' => $employee->department
                    ];
                })->toArray();
            })
            ->toArray();
    }

    /**
     * تحويل اسم المشروع للإنجليزية
     */
    private function getProjectName($project)
    {
        $names = [
            'jeddah' => 'جدة',
            'albashaer' => 'البشائر', 
            'dhahran' => 'الظهران',
            'alfursan' => 'الفرسان'
        ];

        return $names[$project] ?? $project;
    }

    /**
     * عرض بيانات موظف مفصل
     */
    public function show($id)
    {
        if (!auth()->user()->userCan('view_staff_tree')) {
            abort(403, 'ليس لديك صلاحية لعرض بيانات الموظف');
        }

        $employee = StaffTree::with(['manager', 'subordinates'])
            ->findOrFail($id);

        return view('staff_tree.show', compact('employee'));
    }

    /**
     * تفعيل/تعطيل موظف
     */
    public function toggleStatus($id)
    {
        $error = $this->checkPermission('edit_staff', 'ليس لديك صلاحية لتعديل حالة الموظف');
        if ($error) return $error;

        try {
            $employee = StaffTree::findOrFail($id);
            $employee->update([
                'is_active' => !$employee->is_active
            ]);

            $status = $employee->is_active ? 'مفعل' : 'معطل';
            return redirect()->route('admin.staff-tree.index')
                ->with('success', "تم $status الموظف بنجاح");

        } catch (\Exception $e) {
            Log::error('Error toggling staff status: ' . $e->getMessage());
            
            return redirect()->route('admin.staff-tree.index')
                ->with('error', 'حدث خطأ أثناء تغيير حالة الموظف: ' . $e->getMessage());
        }
    }

    /**
     * البحث في شجرة الموظفين
     */
    public function search(Request $request)
    {
        if (!auth()->user()->userCan('view_staff_tree')) {
            abort(403, 'ليس لديك صلاحية للبحث في شجرة الموظفين');
        }

        $query = StaffTree::query();

        if ($request->has('name') && $request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('position') && $request->position) {
            $query->where('position', 'like', '%' . $request->position . '%');
        }

        if ($request->has('department') && $request->department) {
            $query->where('department', 'like', '%' . $request->department . '%');
        }

        if ($request->has('project') && $request->project) {
            $query->where('project', $request->project);
        }

        $employees = $query->where('is_active', true)
            ->with('manager')
            ->orderBy('name')
            ->get();

        return view('staff_tree.search', compact('employees'));
    }

    /**
     * فحص الصلاحيات - لأغراض التصحيح
     */
    public function checkPermissions()
    {
        $user = auth()->user();
        
        if (!$user) {
            return "❌ لا يوجد مستخدم مسجل دخول";
        }

        $permissions = [
            'is_admin' => $user->is_admin,
            'is_progresses' => $user->is_progresses,
            'is_manger' => $user->is_manger,
            
            // صلاحيات staff tree
            'view_staff_tree' => $user->userCan('view_staff_tree'),
            'create_staff' => $user->userCan('create_staff'),
            'edit_staff' => $user->userCan('edit_staff'),
            'delete_staff' => $user->userCan('delete_staff'),
        ];

        // جلب بيانات الـ Staff Tree لكل مشروع
        $projects = ['jeddah', 'albashaer', 'dhahran', 'alfursan'];
        $staffTrees = [];
        
        foreach ($projects as $project) {
            $staffTrees[$project] = $this->getStaffTreeByProject($project);
        }

        return view('staff_tree.check_permissions', compact('user', 'permissions', 'staffTrees'));
    }
}