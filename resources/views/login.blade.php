<!DOCTYPE html>

<html class="h-full" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>The Sanctuary - Login Administrativo</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&amp;family=Public+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "tertiary-fixed-dim": "#3cddc7",
                        "inverse-on-surface": "#eff1f3",
                        "surface-container": "#eceef0",
                        "on-background": "#191c1e",
                        "surface-bright": "#f7f9fb",
                        "on-tertiary-fixed": "#00201c",
                        "on-error": "#ffffff",
                        "primary-fixed-dim": "#81d1f0",
                        "on-secondary": "#ffffff",
                        "outline": "#6f787d",
                        "on-secondary-container": "#57657a",
                        "surface-dim": "#d8dadc",
                        "on-secondary-fixed": "#0d1c2e",
                        "inverse-surface": "#2d3133",
                        "secondary-container": "#d5e3fc",
                        "on-primary-fixed-variant": "#004d62",
                        "tertiary": "#005d53",
                        "error-container": "#ffdad6",
                        "tertiary-container": "#00786b",
                        "outline-variant": "#bec8cd",
                        "on-surface-variant": "#3f484c",
                        "tertiary-fixed": "#62fae3",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-container": "#d3f1ff",
                        "secondary": "#515f74",
                        "surface-container-low": "#f2f4f6",
                        "surface-container-high": "#e6e8ea",
                        "on-secondary-fixed-variant": "#3a485b",
                        "on-tertiary-fixed-variant": "#005047",
                        "on-surface": "#191c1e",
                        "secondary-fixed": "#d5e3fc",
                        "primary": "#005a71",
                        "background": "#f7f9fb",
                        "on-primary-fixed": "#001f29",
                        "primary-container": "#0e7490",
                        "on-primary": "#ffffff",
                        "surface-variant": "#e0e3e5",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-container": "#91ffec",
                        "secondary-fixed-dim": "#b9c7df",
                        "primary-fixed": "#b9eaff",
                        "surface-tint": "#006781",
                        "inverse-primary": "#81d1f0",
                        "error": "#ba1a1a",
                        "surface": "#f7f9fb",
                        "surface-container-highest": "#e0e3e5",
                        "on-error-container": "#93000a"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Public Sans"],
                        "label": ["Public Sans"]
                    }
                },
            },
        }
    </script>
<style>.material-symbols-outlined {
    font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24
    }
body {
    font-family: "Public Sans", sans-serif
    }
h1, h2, h3 {
    font-family: "Manrope", sans-serif
    }
.glass-panel {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(16px)
    }
.bg-medical-texture {
    background-image: linear-gradient(rgba(247, 249, 251, 0.8), rgba(247, 249, 251, 0.6)), url(https://lh3.googleusercontent.com/aida-public/AB6AXuDC621hCiwjJ39grVjXz-5jaMVtavLLvAGrAufN3LINc5bYKKemBAf8m1-iU2zjiIGcDE1IPnMFzK_yvKc_oj1mU0DdgBF_Cg55JkFe4AhaQHkAeOm_W3bdnNb6vkjCacI5HKE5lxOYTYP9paGsBd4N4r9CONQ7InnD2DO08wrxdxrXXVncJVtTI5nuYZj25bXHxUJ0fdintP9jvnPTu-hyb6NGE7vBc59KOTM8iTefJSoIwbS5rOamgbHcnhYP2JZb6xl9Ky-hee2d);
    background-size: cover;
    background-position: center
    }</style>
</head>
<body class="h-full bg-background flex items-center justify-center p-6 bg-medical-texture" data-alt="interior of a modern minimalist medical clinic with clean white architecture soft lighting and blurred professional medical equipment in the background">
<!-- Login Container -->
<main class="w-full max-w-md">
<!-- Brand Identity Section -->
<div class="mb-10 text-center">
<div class="inline-flex items-center justify-center bg-primary-container p-3 rounded-xl mb-4 shadow-sm">
<span class="material-symbols-outlined text-on-primary-container text-3xl" style="font-variation-settings: 'FILL' 1;">medical_services</span>
</div>
<h1 class="text-3xl font-extrabold text-primary tracking-tight">The Sanctuary</h1>
<p class="text-on-surface-variant font-medium mt-1">Portal Administrativo Clínico</p>
</div>
<!-- Central Login Card -->
<div class="surface-container-lowest bg-white rounded-xl shadow-[0_12px_40px_rgba(25,28,30,0.06)] overflow-hidden border border-white/20">
<div class="p-8 md:p-10">
<div class="mb-8">
<h2 class="text-xl font-bold text-on-surface">Bienvenido de nuevo</h2>
<p class="text-sm text-on-surface-variant mt-1">Por favor, identifíquese para acceder al sistema.</p>
</div>
<form class="space-y-6">
<!-- Identity Input -->
<div>
<label class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-2 ml-1" for="id-professional">Email / ID Profesional</label>
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-outline text-lg group-focus-within:text-primary transition-colors">badge</span>
</div>
<input class="block w-full pl-10 pr-4 py-3 bg-surface-container-highest border-none focus:ring-0 focus:border-b-2 focus:border-primary rounded-lg text-on-surface placeholder-outline-variant transition-all duration-200" id="id-professional" name="id-professional" placeholder="ej. DR-7890123" required="" type="text"/>
</div>
</div>
<!-- Password Input -->
<div>
<div class="flex items-center justify-between mb-2 ml-1">
<label class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wider" for="password">Contraseña</label>
<a class="text-xs font-semibold text-primary hover:text-primary-container transition-colors" href="#">Olvidé mi contraseña</a>
</div>
<div class="relative group">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<span class="material-symbols-outlined text-outline text-lg group-focus-within:text-primary transition-colors">lock</span>
</div>
<input class="block w-full pl-10 pr-10 py-3 bg-surface-container-highest border-none focus:ring-0 focus:border-b-2 focus:border-primary rounded-lg text-on-surface placeholder-outline-variant transition-all duration-200" id="password" name="password" placeholder="••••••••" required="" type="password"/>
<button class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline hover:text-on-surface transition-colors" type="button">
<span class="material-symbols-outlined text-lg">visibility</span>
</button>
</div>
</div>
<!-- Options -->
<div class="flex items-center">
<input class="h-4 w-4 text-primary focus:ring-primary border-outline-variant rounded" id="remember-me" name="remember-me" type="checkbox"/>
<label class="ml-2 block text-sm text-on-surface-variant font-medium" for="remember-me">
                            Recordarme en este equipo
                        </label>
</div>
<!-- Action Button -->
<div class="pt-2">
<button class="w-full flex justify-center items-center gap-2 py-4 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-on-primary bg-gradient-to-r from-primary to-primary-container hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all duration-200 transform active:scale-95" type="submit">
                            Acceder al Panel
                            <span class="material-symbols-outlined text-lg">arrow_forward</span>
</button>
</div>
</form>
<!-- Help Link -->
<div class="mt-8 text-center">
<p class="text-xs text-on-surface-variant flex items-center justify-center gap-1">
<span class="material-symbols-outlined text-sm">support_agent</span>
                        ¿Necesita ayuda técnica? 
                        <a class="font-bold text-primary hover:underline" href="#">Contactar soporte</a>
</p>
</div>
</div>
<!-- Bottom Indicator -->
<div class="bg-surface-container-low py-4 px-8 flex justify-center items-center gap-4">
<div class="flex items-center gap-1.5">
<div class="w-2 h-2 rounded-full bg-tertiary"></div>
<span class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Servidores Activos</span>
</div>
<div class="h-4 w-[1px] bg-outline-variant/30"></div>
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-sm text-outline">verified_user</span>
<span class="text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Conexión Segura</span>
</div>
</div>
</div>
<!-- Shared Component: Footer (Contextual Suppression of Full Version) -->
<footer class="flex flex-col items-center gap-2 pt-12 pb-8 w-full opacity-60">
<p class="text-xs font-['Public_Sans'] tracking-wide text-slate-500">
                © 2024 The Clinical Sanctuary. Secure Administrative Access.
            </p>
<div class="flex gap-4">
<a class="text-xs font-['Public_Sans'] tracking-wide text-slate-400 hover:text-[#0e7490] transition-opacity duration-300" href="#">Privacy Policy</a>
<a class="text-xs font-['Public_Sans'] tracking-wide text-slate-400 hover:text-[#0e7490] transition-opacity duration-300" href="#">Terms of Service</a>
<a class="text-xs font-['Public_Sans'] tracking-wide text-slate-400 hover:text-[#0e7490] transition-opacity duration-300" href="#">Security Protocols</a>
</div>
</footer>
</main>
</body></html>