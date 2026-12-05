<x-layout-app page title="Home">
    @can('admin')
        <h1>Welcome, Admin!</h1>
        <p>You have access to admin features.</p>
    @else
        <h1>Welcome, User!</h1>
    @endcan
</x-layout-app>