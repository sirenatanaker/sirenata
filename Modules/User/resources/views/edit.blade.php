<x-layouts.app title="Update User">
    <div class="flex flex-col items-center justify-center min-h-screen">
    <h1 class="text-center font-bold text-2xl mb-5">Update User</h1>
    <div class="w-full max-w-md">
        <x-validation-errors class="mb-4" />
    </div>
    
    <div class="w-full max-w-md bg-white p-6 border border-slate-200 rounded-lg shadow-xs">
        <form action="{{ route('user.update', $user->id) }}" method="POST">
            @method('PUT')
            @csrf
            <h5 class="text-xl font-semibold text-slate-900 mb-6">Update User</h5>
            <div class="mb-4">
                <label for="name" class="block mb-2.5 text-sm font-medium text-slate-900">Name</label>
                <input type="name" value="{{ $user->name }}" id="name" name="name"
                    class="bg-slate-50 border cursor-not-allowed border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-[#13416B] focus:border-[#13416B] block w-full px-3 py-2.5 shadow-xs placeholder:text-slate-400"
                    placeholder="" readonly />
            </div>
            <div class="mb-4">
                <label for="email" class="block mb-2.5 text-sm font-medium text-slate-900">Email</label>
                <input type="email" value="{{ $user->email }}" id="email" name="email"
                    class="bg-slate-50 border cursor-not-allowed border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-[#13416B] focus:border-[#13416B] block w-full px-3 py-2.5 shadow-xs placeholder:text-slate-400"
                    placeholder="" readonly />
            </div>
            <div class="mb-4">
                <label for="role" class="block mb-2.5 text-sm font-medium text-slate-900">Role</label>
                <select id="role" name="role" class="block w-full px-3 py-2.5 bg-slate-50 border border-slate-300 text-slate-900 text-sm rounded-lg focus:ring-[#13416B] focus:border-[#13416B] shadow-xs placeholder:text-slate-400">
                    <option value="" selected>Select an option Role User</option>
                    @foreach ($roles as $role)
                    {{-- {{ $permission->module === $status->value ? 'selected' : '' }} --}}
                        <option value="{{ $role->uuid }}"@selected(old('role', $user->roles->first()?->uuid) == $role->uuid)>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="role" class="block mb-2.5 text-sm font-medium text-slate-900">Permission</label>
                <div class="">
                    @foreach ($permissions as $permission)
                    <div class="flex items-center p-2 hover:bg-slate-100 rounded cursor-pointer">
                        <input 
                            id="permission-{{ $permission->uuid }}" 
                            type="checkbox" 
                            name="permissions[]" 
                            value="{{ $permission->uuid }}"
                            @checked(in_array($permission->uuid, old('permissions', $user->permissions->pluck('uuid')->toArray())))
                            class="w-4 h-4 border border-slate-300 rounded-xs bg-slate-50 focus:ring-2 focus:ring-[#13416B]"
                        />
                        <label 
                            for="permission-{{ $permission->uuid }}" 
                            class="select-none ms-2 text-sm font-medium text-slate-600 cursor-pointer"
                        >
                            {{ $permission->name }}
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
            
            
            <button type="submit"
                class="text-white bg-[#0B5CFF] box-border border border-transparent hover:bg-[#094EE0] focus:ring-4 focus:ring-blue-200 shadow-xs font-medium leading-5 rounded-lg text-sm px-4 py-2.5 focus:outline-none w-full mb-3">
                Update User
            </button>
        </form>
    </div>
</div>
</x-layouts.app>
