@extends('layouts.app')
@section('title', $mode === 'create' ? 'เพิ่มผู้ใช้' : 'แก้ไขผู้ใช้')
@section('header', $mode === 'create' ? 'เพิ่มผู้ใช้' : 'แก้ไขผู้ใช้: '.$user->name)

@section('content')
<div class="max-w-2xl">
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('users.index') }}" class="hover:underline text-indigo-600">← จัดการผู้ใช้</a>
    </div>

    <form method="POST"
          action="{{ $mode === 'create' ? route('users.store') : route('users.update', $user) }}"
          class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 space-y-5">
        @csrf
        @if($mode === 'edit') @method('PUT') @endif

        {{-- Name + Email --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">ชื่อ-นามสกุล *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">อีเมล *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
        </div>

        {{-- Role --}}
        <div>
            <label class="block text-sm font-medium mb-1">บทบาท *</label>
            <div class="flex gap-4">
                @foreach(['STAFF' => 'เจ้าหน้าที่ (Staff)', 'MANAGER' => 'ผู้จัดการ (Manager)'] as $val => $label)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="role" value="{{ $val }}"
                               {{ old('role', $user->role ?? 'STAFF') === $val ? 'checked' : '' }}
                               class="text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Dept + Position + Level --}}
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">แผนก</label>
                <input type="text" name="department" value="{{ old('department', $user->department) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">ตำแหน่ง</label>
                <input type="text" name="position" value="{{ old('position', $user->position) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">ระดับ</label>
                <input type="text" name="level" value="{{ old('level', $user->level) }}"
                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
        </div>

        {{-- Password --}}
        <div class="border-t border-gray-100 dark:border-gray-700 pt-5">
            <p class="text-sm font-medium mb-3">
                รหัสผ่าน
                @if($mode === 'edit')
                    <span class="text-gray-400 font-normal">(เว้นว่างไว้ถ้าไม่ต้องการเปลี่ยน)</span>
                @else
                    <span class="text-red-500">*</span>
                @endif
            </p>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-500 mb-1">รหัสผ่าน{{ $mode === 'create' ? ' *' : 'ใหม่' }}</label>
                    <input type="password" name="password"
                           {{ $mode === 'create' ? 'required' : '' }}
                           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm text-gray-500 mb-1">ยืนยันรหัสผ่าน</label>
                    <input type="password" name="password_confirmation"
                           class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
                {{ $mode === 'create' ? 'สร้างผู้ใช้' : 'บันทึกการเปลี่ยนแปลง' }}
            </button>
            <a href="{{ route('users.index') }}"
               class="px-5 py-2 text-sm text-gray-600 dark:text-gray-400 hover:underline">ยกเลิก</a>
        </div>
    </form>
</div>
@endsection
