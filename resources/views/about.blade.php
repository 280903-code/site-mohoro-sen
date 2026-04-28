@extends('layouts.app')

@section('title', 'À Propos - CEMS')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-blue mb-4">À Propos du CEMS</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Découvrez notre histoire, notre mission et notre vision pour la communauté étudiante mohoroise.
        </p>
    </div>

    <!-- Mission Section -->
    <section class="mb-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-blue mb-6">Notre Mission</h2>
                <p class="text-lg text-gray-600 mb-4">
                    Le Consortium des Étudiants Mohorois au Sénégal (CEMS) a pour mission de rassembler, 
                    soutenir et promouvoir les étudiants mohorois dans leur parcours académique et professionnel.
                </p>
                <p class="text-lg text-gray-600 mb-4">
                    Nous œuvrons pour créer une communauté solidaire où chaque étudiant peut trouver 
                    le soutien nécessaire pour réussir ses études et s'épanouir.
                </p>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center">
                        <span class="text-green mr-3">✓</span>
                        Soutien académique et mentorat
                    </li>
                    <li class="flex items-center">
                        <span class="text-green mr-3">✓</span>
                        Solidarité et entraide mutuelle
                    </li>
                    <li class="flex items-center">
                        <span class="text-green mr-3">✓</span>
                        Promotion de l'excellence
                    </li>
                    <li class="flex items-center">
                        <span class="text-green mr-3">✓</span>
                        Développement professionnel
                    </li>
                </ul>
            </div>
            <div class="bg-gradient-to-br from-blue-100 to-green-100 rounded-lg p-8 text-center">
                <div class="text-6xl font-bold text-blue mb-4">CEMS</div>
                <div class="text-xl text-gray-600">Consortium des Étudiants Mohorois</div>
                <div class="text-lg text-gray-500 mt-2">Au Sénégal</div>
            </div>
        </div>
    </section>

    <!-- Vision Section -->
    <section class="mb-16 bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-3xl font-bold text-blue mb-6 text-center">Notre Vision</h2>
        <p class="text-lg text-gray-600 text-center max-w-3xl mx-auto mb-8">
            Nous aspirons à devenir la référence en matière d'organisation étudiante au Sénégal, 
            en créant un environnement où chaque étudiant mohorois peut atteindre son plein potentiel 
            académique, professionnel et personnel.
        </p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="bg-blue-light rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">🎓</span>
                </div>
                <h3 class="font-semibold text-blue mb-2">Excellence Académique</h3>
                <p class="text-gray-600 text-sm">Promouvoir la réussite scolaire et l'excellence intellectuelle</p>
            </div>
            <div class="text-center">
                <div class="bg-green-light rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">🤝</span>
                </div>
                <h3 class="font-semibold text-green mb-2">Solidarité</h3>
                <p class="text-gray-600 text-sm">Créer des liens forts et durables entre les étudiants</p>
            </div>
            <div class="text-center">
                <div class="bg-blue-light rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">🚀</span>
                </div>
                <h3 class="font-semibold text-blue mb-2">Innovation</h3>
                <p class="text-gray-600 text-sm">Encourager l'innovation et l'entrepreneuriat</p>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="mb-16">
        <h2 class="text-3xl font-bold text-blue mb-8 text-center">Nos Valeurs</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-4">🌟</div>
                <h3 class="font-semibold text-blue mb-2">Intégrité</h3>
                <p class="text-gray-600 text-sm">Agir avec honnêteté et transparence</p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-4">💪</div>
                <h3 class="font-semibold text-green mb-2">Engagement</h3>
                <p class="text-gray-600 text-sm">S'engager pleinement dans nos actions</p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-4">🤝</div>
                <h3 class="font-semibold text-blue mb-2">Respect</h3>
                <p class="text-gray-600 text-sm">Respecter la diversité et les différences</p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                <div class="text-4xl mb-4">🎯</div>
                <h3 class="font-semibold text-green mb-2">Excellence</h3>
                <p class="text-gray-600 text-sm">Viser l'excellence dans tout ce que nous faisons</p>
            </div>
        </div>
    </section>

    <!-- History Section -->
    <section class="mb-16">
        <h2 class="text-3xl font-bold text-blue mb-8 text-center">Notre Histoire</h2>
        <div class="bg-gradient-to-r from-blue-50 to-green-50 rounded-lg p-8">
            <div class="max-w-4xl mx-auto">
                <p class="text-lg text-gray-600 mb-4">
                    Fondé en 2014 par un groupe d'étudiants visionnaires, le CEMS est né de la nécessité 
                    de créer une structure solide pour représenter et soutenir les étudiants mohorois au Sénégal.
                </p>
                <p class="text-lg text-gray-600 mb-4">
                    Au fil des années, nous avons développé de nombreux programmes et initiatives qui ont 
                    bénéficié à des centaines d'étudiants, renforçant ainsi notre position comme organisation 
                    de référence dans la communauté estudiantine.
                </p>
                <p class="text-lg text-gray-600">
                    Aujourd'hui, le CEMS continue de grandir et d'innover, tout en restant fidèle à ses 
                    valeurs fondamentales et à sa mission première : servir les étudiants mohorois.
                </p>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    @guest
        <div class="text-center bg-gradient-to-r from-blue-600 to-green-600 rounded-lg p-8 text-white">
            <h2 class="text-2xl font-bold mb-4">Rejoignez Notre Communauté</h2>
            <p class="mb-6">Faites partie d'une organisation qui fait une réelle différence dans la vie des étudiants.</p>
            <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-block">
                Nous Rejoindre
            </a>
        </div>
    @endguest
</div>
@endsection
