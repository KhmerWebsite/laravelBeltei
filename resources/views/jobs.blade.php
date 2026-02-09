<x-layout title="Job page">
    <x-slot:heading>Job list</x-slot:heading>
    @foreach($jobs as $job)
        <li>
            Position: {{$job['position']}} - Salary per month <b>{{$job['salary']}}</b> USD
            <a class="text-blue-500" href="{{ route('jobDetails', ['id' => $job['id']]) }}">
                View
            </a>

            <hr>
        </li>
    @endforeach
</x-layout>