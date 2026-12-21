<x-layouts.app title="Edit Student">
    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 md:p-8">
    <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <x-students.form :student="$student" />

        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
        <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Update Student</button>
        <a href="{{ route('students.show', $student) }}" class="rounded-md border border-gray-300 px-4 py-2 text-center text-gray-700 hover:bg-gray-50">Cancel</a>
        </div>
    </form>
    </div>
</x-layouts.app>
