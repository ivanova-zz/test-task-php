<x-layouts::app :title="__('Dashboard')">

<h2>Users</h2>
<ul id="users" class="space-y-2"></ul>

<hr>

<h2>Messages</h2>
<div id="messages"></div>

<input class="w-full border rounded-lg block" id="text">
<button class="group/disclosure-button mb-[2px] flex h-10 w-full items-center rounded-lg" id="sendBtn">Send</button>
<script>
window.userId = {{ auth()->id() }};
</script>

</x-layouts::app>