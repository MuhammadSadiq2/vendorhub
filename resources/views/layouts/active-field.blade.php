<div>
    <input type="hidden" name="is_active" value="0">
    <label class="inline-flex items-center gap-3 text-sm font-semibold">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $active ?? false)) class="rounded border-slate-300 text-indigo-600">
        Active
    </label>
    <x-input-error :messages="$errors->get('is_active')" class="mt-1.5" />
</div>