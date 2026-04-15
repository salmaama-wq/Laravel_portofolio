<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-pink-50 via-white to-blue-50 text-gray-800 scroll-smooth">

<!-- NAVBAR -->
<nav class="bg-white/70 backdrop-blur shadow fixed w-full z-10">
    <div class="max-w-6xl mx-auto px-6 py-3 flex justify-between items-center">
        <h1 class="font-bold text-xl text-pink-600">MyPortfolio</h1>
        <div class="space-x-6 text-sm font-medium">
            <a href="#about" class="hover:text-pink-500">About</a>
            <a href="#skills" class="hover:text-pink-500">Skills</a>
            <a href="#experience" class="hover:text-pink-500">Experience</a>
            <a href="#projects" class="hover:text-pink-500">Projects</a>
            <a href="#contact" class="hover:text-pink-500">Contact</a>
        </div>
    </div>
</nav>

<div class="pt-24"></div>

<!-- HERO -->
<section class="max-w-6xl mx-auto px-6 mb-14">
    <div class="bg-white rounded-3xl shadow-lg p-8 flex flex-col md:flex-row items-center gap-8 hover:shadow-xl transition">

        <img src="{{ asset('image/poto gue.jpeg') }}"
            class="w-60 h-60 object-cover rounded-full border-4 border-pink-300 shadow-lg">

        <div class="text-center md:text-left">
            <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
            <p class="text-gray-500 mt-2">{{ $user->short_bio }}</p>

            <div class="mt-4 flex flex-wrap gap-2 justify-center md:justify-start">
                @foreach($contacts as $contact)
                    <span class="bg-pink-100 text-pink-600 text-xs px-3 py-1 rounded-full">
                        {{ $contact->name }}
                    </span>
                @endforeach
            </div>
        </div>

    </div>
</section>

<!-- ABOUT -->
<section id="about" class="max-w-6xl mx-auto px-6 py-10">
    <h2 class="text-2xl font-bold text-center mb-6">About Me</h2>

    @if($about)
    <div class="grid md:grid-cols-2 gap-8">

        <div class="bg-white p-6 rounded-2xl shadow">
            <p><strong>📍 Location:</strong> {{ $about->location }}</p>
            <p><strong>🎂 Birth:</strong> {{ $about->date_of_birth }}</p>

            <p class="mt-4 text-gray-600">
                {{ $about->description }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h3 class="font-semibold text-pink-600 mb-2">Vision</h3>
            <p class="mb-4">{{ $about->professional_vision }}</p>

            <h3 class="font-semibold text-pink-600 mb-2">Mission</h3>
            <p>{{ $about->mission }}</p>
        </div>

    </div>
    @endif
</section>

<!-- SKILLS -->
<section id="skills" class="py-10">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-2xl font-bold text-center mb-6">Skills</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($skills as $skill)
                <div class="bg-white p-5 rounded-xl shadow hover:scale-105 transition">
                    <h3 class="font-semibold text-pink-600">{{ $skill->skill_name }}</h3>
                    <p class="text-sm text-gray-500">{{ $skill->proficiency_level }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- EXPERIENCE -->
<section id="experience" class="max-w-6xl mx-auto px-6 py-10">
    <h2 class="text-2xl font-bold text-center mb-6">Experience</h2>

    <div class="space-y-6">
        @foreach($experiences as $exp)
            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-pink-500 hover:shadow-lg transition">
                <h3 class="font-semibold text-lg">{{ $exp->position_title }}</h3>
                <p class="text-gray-500">{{ $exp->organization_name }}</p>

                <p class="text-sm text-gray-400">
                    {{ $exp->start_date }} -
                    {{ $exp->is_current ? 'Present' : $exp->end_date }}
                </p>

                <p class="mt-2 text-gray-600">{{ $exp->description }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- PROJECTS -->
<section id="projects" class="py-10">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-2xl font-bold text-center mb-6">Projects</h2>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden">

                    @if($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}"
                            class="w-full h-44 object-cover">
                    @endif

                    <div class="p-5">
                        <h3 class="font-semibold text-lg">{{ $project->title }}</h3>
                        <p class="text-sm text-gray-400">{{ $project->project_type }}</p>

                        <p class="text-sm mt-2 text-gray-600 line-clamp-3">
                            {{ $project->description }}
                        </p>

                        <div class="mt-3 flex gap-4">
                            @if($project->project_url)
                                <a href="{{ $project->project_url }}" class="text-pink-500 text-sm hover:underline">Live</a>
                            @endif

                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" class="text-pink-500 text-sm hover:underline">GitHub</a>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="max-w-6xl mx-auto px-6 py-10">
    <h2 class="text-2xl font-bold text-center mb-6">Contact</h2>

    <div class="grid md:grid-cols-3 gap-5">
        @foreach($contacts as $contact)
            <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition text-center">
                <h3 class="font-semibold text-pink-600">{{ $contact->name }}</h3>
                <p class="text-gray-600 mt-1">{{ $contact->contact_value }}</p>
            </div>
        @endforeach
    </div>
</section>

</body>
</html>