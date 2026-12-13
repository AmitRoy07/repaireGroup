<x-email-layout :heading="'New '.$kind" :$reference>
    <p>Repair Group received a new request. Sign in to the admin panel to review it.</p>
    <p><a href="{{ url('/admin') }}" style="color:#1056c7;">Open the admin panel</a></p>
</x-email-layout>
