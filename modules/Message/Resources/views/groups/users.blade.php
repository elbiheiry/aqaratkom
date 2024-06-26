<table class="table table-report -mt-2">
    <thead>
        <tr>
            <th class="text-center whitespace-nowrap">
                <input type="checkbox" name="users" onclick="checkAll()" id="users">
            </th>
            <th class="text-center whitespace-nowrap">{{ __('validation.attributes.id') }}</th>
            <th class="text-center whitespace-nowrap">الإسم</th>
            <th class="text-center whitespace-nowrap">رقم الجوال</th>
            <th class="text-center whitespace-nowrap">البريد الإلكتروني</th>
            <th class="text-center whitespace-nowrap">حالة التوثيق</th>
            <th class="text-center whitespace-nowrap">نوع الحساب</th>
        </tr>
    </thead>
    <tbody class="text-center">
        @php
            $x = 1;
        @endphp
        @foreach ($users as $index => $user)
            <tr class="intro-x">
                <td>
                    <input type="checkbox" name="user[]" value="{{ $user->id }}" class='user1'
                        onclick="checkone(this)"
                        {{ isset($group) && $group->users->contains($user->id) ? 'checked' : '' }}>
                </td>
                <td class="w-40">
                    {{ $x }}
                </td>
                <td class="w-40">
                    {{ $user->name }}
                </td>
                <td class="w-40">
                    {{ $user->name }}
                </td>
                <td class="w-40">
                    {{ $user->phone }}
                </td>
                <td class="w-40">
                    {{ $user->is_authorized == 1 ? __('admin.is_authorized') : __('admin.not_authorized') }}
                </td>
                <td class="w-40">
                    @switch($user->type)
                        @case('customer')
                            باحث
                        @break

                        @case('owner')
                            مالك
                        @break

                        @case('company')
                            شركة
                        @break

                        @case('marketer')
                            مسوق
                        @break

                        @default
                    @endswitch
                </td>
            </tr>
            @php
                $x++;
            @endphp
        @endforeach
    </tbody>
</table>
