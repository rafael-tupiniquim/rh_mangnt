<x-layout-app page-title="User Profile">
    <div class="w-q1">
        <h3>User Profile</h3>

        <hr>

        <x-profile-user-data />

        <hr>

        <div class="container-fluid m-0 p-0 mt-5">

            <div class="row">
                <x-profile-user-change-password />
                {{--  component name - email --}}
                
            </div>
        </div>
    </div>
</x-layout-app>
