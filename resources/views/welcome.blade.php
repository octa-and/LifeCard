<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        
        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */@layer theme{:root,:host{--font-sans:'Instrument Sans',ui-sans-serif,system-ui,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji";--font-serif:ui-serif,Georgia,Cambria,"Times New Roman",Times,serif;--font-mono:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;--color-red-50:oklch(.971 .013 17.38);--color-red-100:oklch(.936 .032 17.717);--color-red-200:oklch(.885 .062 18.334);--color-red-300:oklch(.808 .114 19.571);--color-red-400:oklch(.704 .191 22.216);--color-red-500:oklch(.637 .237 25.331);--color-red-600:oklch(.577 .245 27.325);--color-red-700:oklch(.505 .213 27.518);--color-red-800:oklch(.444 .177 26.899);--color-red-900:oklch(.396 .141 25.723);--color-red-950:oklch(.258 .092 26.042);--color-orange-50:oklch(.98 .016 73.684);--color-orange-100:oklch(.954 .038 75.164);--color-orange-200:oklch(.901 .076 70.697);--color-orange-300:oklch(.837 .128 66.29);--color-orange-400:oklch(.75 .183 55.934);--color-orange-500:oklch(.705 .213 47.604);--color-orange-600:oklch(.646 .222 41.116);--color-orange-700:oklch(.553 .195 38.402);--color-orange-800:oklch(.47 .157 37.304);--color-orange-900:oklch(.408 .123 38.172);--color-orange-950:oklch(.266 .079 36.259);--color-amber-50:oklch(.987 .022 95.277);--color-amber-100:oklch(.962 .059 95.617);--color-amber-200:oklch(.924 .12 95.746);--color-amber-300:oklch(.879 .169 91.605);--color-amber-400:oklch(.828 .189 84.429);--color-amber-500:oklch(.769 .188 70.08);--color-amber-600:oklch(.666 .179 58.318);--color-amber-700:oklch(.555 .163 48.998);--color-amber-800:oklch(.473 .137 46.201);--color-amber-900:oklch(.414 .112 45.904);--color-amber-950:oklch(.279 .077 45.635);--color-yellow-50:oklch(.987 .026 102.212);--color-yellow-100:oklch(.973 .071 103.193);--color-yellow-200:oklch(.945 .129 101.54);--color-yellow-300:oklch(.905 .182 98.111);--color-yellow-400:oklch(.852 .199 91.936);--color-yellow-500:oklch(.795 .184 86.047);--color-yellow-600:oklch(.681 .162 75.834);--color-yellow-700:oklch(.554 .135 66.442);--color-yellow-800:oklch(.476 .114 61.907);--color-yellow-900:oklch(.421 .095 57.708);--color-yellow-950:oklch(.286 .066 53.813);--color-lime-50:oklch(.986 .031 120.757);--color-lime-100:oklch(.967 .067 122.328);--color-lime-200:oklch(.938 .127 124.321);--color-lime-300:oklch(.897 .196 126.665);--color-lime-400:oklch(.841 .238 128.85);--color-lime-500:oklch(.768 .233 130.85);--color-lime-600:oklch(.648 .2 131.684);--color-lime-700:oklch(.532 .157 131.589);--color-lime-800:oklch(.453 .124 130.933);--color-lime-900:oklch(.405 .101 131.063);--color-lime-950:oklch(.274 .072 132.109);--color-green-50:oklch(.982 .018 155.826);--color-green-100:oklch(.962 .044 156.743);--color-green-200:oklch(.925 .084 155.995);--color-green-300:oklch(.871 .15 154.449);--color-green-400:oklch(.792 .209 151.711);--color-green-500:oklch(.723 .219 149.579);--color-green-600:oklch(.627 .194 149.214);--color-green-700:oklch(.527 .154 150.069);--color-green-800:oklch(.448 .119 151.328);--color-green-900:oklch(.393 .095 152.535);--color-green-950:oklch(.266 .065 152.934);--color-emerald-50:oklch(.979 .021 166.113);--color-emerald-100:oklch(.95 .052 163.051);--color-emerald-200:oklch(.905 .093 164.15);--color-emerald-300:oklch(.845 .143 164.978);--color-emerald-400:oklch(.765 .177 163.223);--color-emerald-500:oklch(.696 .17 162.48);--color-emerald-600:oklch(.596 .145 163.225);--color-emerald-700:oklch(.508 .118 165.612);--color-emerald-800:oklch(.432 .095 166.913);--color-emerald-900:oklch(.378 .077 168.94);--color-emerald-950:oklch(.262 .051 172.552);--color-teal-50:oklch(.984 .014 180.72);--color-teal-100:oklch(.953 .051 180.801);--color-teal-200:oklch(.91 .096 180.426);--color-teal-300:oklch(.855 .138 181.071);--color-teal-400:oklch(.777 .152 181.912);--color-teal-500:oklch(.704 .14 182.503);--color-teal-600:oklch(.6 .118 184.704);--color-teal-700:oklch(.511 .096 186.391);--color-teal-800:oklch(.437 .078 188.216);--color-teal-900:oklch(.386 .063 188.416);--color-teal-950:oklch(.277 .046 192.524);--color-cyan-50:oklch(.984 .019 200.873);--color-cyan-100:oklch(.956 .045 203.388);--color-cyan-200:oklch(.917 .08 205.041);--color-cyan-300:oklch(.865 .127 207.078);--color-cyan-400:oklch(.789 .154 211.53);--color-cyan-500:oklch(.715 .143 215.221);--color-cyan-600:oklch(.609 .126 221.723);--color-cyan-700:oklch(.52 .105 223.128);--color-cyan-800:oklch(.45 .085 224.283);--color-cyan-900:oklch(.398 .07 227.392);--color-cyan-950:oklch(.302 .056 229.695);--color-sky-50:oklch(.977 .013 236.62);--color-sky-100:oklch(.951 .026 236.824);--color-sky-200:oklch(.901 .058 230.902);--color-sky-300:oklch(.828 .111 230.318);--color-sky-400:oklch(.746 .16 232.661);--color-sky-500:oklch(.685 .169 237.323);--color-sky-600:oklch(.588 .158 241.966);--color-sky-700:oklch(.5 .134 242.749);--color-sky-800:oklch(.443 .11 240.79);--color-sky-900:oklch(.391 .09 240.876);--color-sky-950:oklch(.293 .066 243.157);--color-blue-50:oklch(.97 .014 254.604);--color-blue-100:oklch(.932 .032 255.585);--color-blue-200:oklch(.882 .059 254.128);--color-blue-300:oklch(.809 .105 251.813);--color-blue-400:oklch(.707 .165 254.624);--color-blue-500:oklch(.623 .214 259.815);--color-blue-600:oklch(.546 .245 262.881);--color-blue-700:oklch(.488 .243 264.376);--color-blue-800:oklch(.424 .199 265.638);--color-blue-900:oklch(.379 .146 265.522);--color-blue-950:oklch(.282 .091 267.935);--color-indigo-50:oklch(.962 .018 272.314);--color-indigo-100:oklch(.93 .034 272.788);--color-indigo-200:oklch(.87 .065 274.039);--color-indigo-300:oklch(.785 .115 274.713);--color-indigo-400:oklch(.673 .182 276.935);--color-indigo-500:oklch(.585 .233 277.117);--color-indigo-600:oklch(.511 .262 276.966);--color-indigo-700:oklch(.457 .24 277.023);--color-indigo-800:oklch(.398 .195 277.366);--color-indigo-900:oklch(.359 .144 278.697);--color-indigo-950:oklch(.257 .09 281.288);--color-violet-50:oklch(.969 .016 293.756);--color-violet-100:oklch(.943 .029 294.588);--color-violet-200:oklch(.894 .057 293.283);--color-violet-300:oklch(.811 .111 293.571);--color-violet-400:oklch(.702 .183 293.541);--color-violet-500:oklch(.606 .25 292.717);--color-violet-600:oklch(.541 .281 293.009);--color-violet-700:oklch(.491 .27 292.581);--color-violet-800:oklch(.432 .232 292.759);--color-violet-900:oklch(.38 .189 293.745);--color-violet-950:oklch(.283 .141 291.089);--color-purple-50:oklch(.977 .014 308.299);--color-purple-100:oklch(.946 .033 307.174);--color-purple-200:oklch(.902 .063 306.703);--color-purple-300:oklch(.827 .119 306.383);--color-purple-400:oklch(.714 .203 305.504);--color-purple-500:oklch(.627 .265 303.9);--color-purple-600:oklch(.558 .288 302.321);--color-purple-700:oklch(.496 .265 301.924);--color-purple-800:oklch(.438 .218 303.724);--color-purple-900:oklch(.381 .176 304.987);--color-purple-950:oklch(.291 .149 302.717);--color-fuchsia-50:oklch(.977 .017 320.058);--color-fuchsia-100:oklch(.952 .037 318.852);--color-fuchsia-200:oklch(.903 .076 319.62);--color-fuchsia-300:oklch(.833 .145 321.434);--color-fuchsia-400:oklch(.74 .238 322.16);--color-fuchsia-500:oklch(.667 .295 322.15);--color-fuchsia-600:oklch(.591 .293 322.896);--color-fuchsia-700:oklch(.518 .253 323.949);--color-fuchsia-800:oklch(.452 .211 324.591);--color-fuchsia-900:oklch(.401 .17 325.612);--color-fuchsia-950:oklch(.293 .136 325.661);--color-pink-50:oklch(.971 .014 343.198);--color-pink-100:oklch(.948 .028 342.258);--color-pink-200:oklch(.899 .061 343.231);--color-pink-300:oklch(.823 .12 346.018);--color-pink-400:oklch(.718 .202 349.761);--color-pink-500:oklch(.656 .241 354.308);--color-pink-600:oklch(.592 .249 .584);--color-pink-700:oklch(.525 .223 3.958);--color-pink-800:oklch(.459 .187 3.815);--color-pink-900:oklch(.408 .153 2.432);--color-pink-950:oklch(.284 .109 3.907);--color-rose-50:oklch(.969 .015 12.422);--color-rose-100:oklch(.941 .03 12.58);--color-rose-200:oklch(.892 .058 10.001);--color-rose-300:oklch(.81 .117 11.638);--color-rose-400:oklch(.712 .194 13.428);--color-rose-500:oklch(.645 .246 16.439);--color-rose-600:oklch(.586 .253 17.585);--color-rose-700:oklch(.514 .222 16.935);--color-rose-800:oklch(.455 .188 13.697);--color-rose-900:oklch(.41 .159 10.272);--color-rose-950:oklch(.271 .105 12.094);--color-slate-50:oklch(.984 .003 247.858);--color-slate-100:oklch(.968 .007 247.896);--color-slate-200:oklch(.929 .013 255.508);--color-slate-300:oklch(.869 .022 252.894);--color-slate-400:oklch(.704 .04 256.788);--color-slate-500:oklch(.554 .046 257.417);--color-slate-600:oklch(.446 .043 257.281);--color-slate-700:oklch(.372 .044 257.287);--color-slate-800:oklch(.279 .041 260.031);--color-slate-900:oklch(.208 .042 265.755);--color-slate-950:oklch(.129 .042 264.695);--color-gray-50:oklch(.985 .002 247.839);--color-gray-100:oklch(.967 .003 264.542);--color-gray-200:oklch(.928 .006 264.531);--color-gray-300:oklch(.872 .01 258.338);--color-gray-400:oklch(.707 .022 261.325);--color-gray-500:oklch(.551 .027 264.364);--color-gray-600:oklch(.446 .03 256.802);--color-gray-700:oklch(.373 .034 259.733);--color-gray-800:oklch(.278 .033 256.848);--color-gray-900:oklch(.21 .034 264.665);--color-gray-950:oklch(.13 .028 261.692);--color-zinc-50:oklch(.985 0 0);--color-zinc-100:oklch(.967 .001 286.375);--color-zinc-200:oklch(.92 .004 286.32);--color-zinc-300:oklch(.871 .006 286.286);--color-zinc-400:oklch(.705 .015 286.067);--color-zinc-500:oklch(.552 .016 285.938);--color-zinc-600:oklch(.442 .017 285.786);--color-zinc-700:oklch(.37 .013 285.805);--color-zinc-800:oklch(.274 .006 286.033);--color-zinc-900:oklch(.21 .006 285.885);--color-zinc-950:oklch(.141 .005 285.823);--color-neutral-50:oklch(.985 0 0);--color-neutral-100:oklch(.97 0 0);--color-neutral-200:oklch(.922 0 0);--color-neutral-300:oklch(.87 0 0);--color-neutral-400:oklch(.708 0 0);--color-neutral-500:oklch(.556 0 0);--color-neutral-600:oklch(.439 0 0);--color-neutral-700:oklch(.371 0 0);--color-neutral-800:oklch(.269 0 0);--color-neutral-900:oklch(.205 0 0);--color-neutral-950:oklch(.145 0 0);--color-stone-50:oklch(.985 .001 106.423);--color-stone-100:oklch(.97 .001 106.424);--color-stone-200:oklch(.923 .003 48.717);--color-stone-300:oklch(.869 .005 56.366);--color-stone-400:oklch(.709 .01 56.259);--color-stone-500:oklch(.553 .013 58.071);--color-stone-600:oklch(.444 .011 73.639);--color-stone-700:oklch(.374 .01 67.558);--color-stone-800:oklch(.268 .007 34.298);--color-stone-900:oklch(.216 .006 56.043);--color-stone-950:oklch(.147 .004 49.25);--color-black:#000;--color-white:#fff;--spacing:.25rem;--breakpoint-sm:40rem;--breakpoint-md:48rem;--breakpoint-lg:64rem;--breakpoint-xl:80rem;--breakpoint-2xl:96rem;--container-3xs:16rem;--container-2xs:18rem;--container-xs:20rem;--container-sm:24rem;--container-md:28rem;--container-lg:32rem;--container-xl:36rem;--container-2xl:42rem;--container-3xl:48rem;--container-4xl:56rem;--container-5xl:64rem;--container-6xl:72rem;--container-7xl:80rem;--text-xs:.75rem;--text-xs--line-height:calc(1/.75);--text-sm:.875rem;--text-sm--line-height:calc(1.25/.875);--text-base:1rem;--text-base--line-height: 1.5 ;--text-lg:1.125rem;--text-lg--line-height:calc(1.75/1.125);--text-xl:1.25rem;--text-xl--line-height:calc(1.75/1.25);--text-2xl:1.5rem;--text-2xl--line-height:calc(2/1.5);--text-3xl:1.875rem;--text-3xl--line-height: 1.2 ;--text-4xl:2.25rem;--text-4xl--line-height:calc(2.5/2.25);--text-5xl:3rem;--text-5xl--line-height:1;--text-6xl:3.75rem;--text-6xl--line-height:1;--text-7xl:4.5rem;--text-7xl--line-height:1;--text-8xl:6rem;--text-8xl--line-height:1;--text-9xl:8rem;--text-9xl--line-height:1;--font-weight-thin:100;--font-weight-extralight:200;--font-weight-light:300;--font-weight-normal:400;--font-weight-medium:500;--font-weight-semibold:600;--font-weight-bold:700;--font-weight-extrabold:800;--font-weight-black:900;--tracking-tighter:-.05em;--tracking-tight:-.025em;--tracking-normal:0em;--tracking-wide:.025em;--tracking-wider:.05em;--tracking-widest:.1em;--leading-tight:1.25;--leading-snug:1.375;--leading-normal:1.5;--leading-relaxed:1.625;--leading-loose:2;--radius-xs:.125rem;--radius-sm:.25rem;--radius-md:.375rem;--radius-lg:.5rem;--radius-xl:.75rem;--radius-2xl:1rem;--radius-3xl:1.5rem;--radius-4xl:2rem;--shadow-2xs:0 1px #0000000d;--shadow-xs:0 1px 2px 0 #0000000d;--shadow-sm:0 1px 3px 0 #0000001a,0 1px 2px -1px #0000001a;--shadow-md:0 4px 6px -1px #0000001a,0 2px 4px -2px #0000001a;--shadow-lg:0 10px 15px -3px #0000001a,0 4px 6px -4px #0000001a;--shadow-xl:0 20px 25px -5px #0000001a,0 8px 10px -6px #0000001a;--shadow-2xl:0 25px 50px -12px #00000040;--inset-shadow-2xs:inset 0 1px #0000000d;--inset-shadow-xs:inset 0 1px 1px #0000000d;--inset-shadow-sm:inset 0 2px 4px #0000000d;--drop-shadow-xs:0 1px 1px #0000000d;--drop-shadow-sm:0 1px 2px #00000026;--drop-shadow-md:0 3px 3px #0000001f;--drop-shadow-lg:0 4px 4px #00000026;--drop-shadow-xl:0 9px 7px #0000001a;--drop-shadow-2xl:0 25px 25px #00000026;--ease-in:cubic-bezier(.4,0,1,1);--ease-out:cubic-bezier(0,0,.2,1);--ease-in-out:cubic-bezier(.4,0,.2,1);--animate-spin:spin 1s linear infinite;--animate-ping:ping 1s cubic-bezier(0,0,.2,1)infinite;--animate-pulse:pulse 2s cubic-bezier(.4,0,.6,1)infinite;--animate-bounce:bounce 1s infinite;--blur-xs:4px;--blur-sm:8px;--blur-md:12px;--blur-lg:16px;--blur-xl:24px;--blur-2xl:40px;--blur-3xl:64px;--perspective-dramatic:100px;--perspective-near:300px;--perspective-normal:500px;--perspective-midrange:800px;--perspective-distant:1200px;--aspect-video:16/9;--default-transition-duration:.15s;--default-transition-timing-function:cubic-bezier(.4,0,.2,1);--default-font-family:var(--font-sans);--default-font-feature-settings:var(--font-sans--font-feature-settings);--default-font-variation-settings:var(--font-sans--font-variation-settings);--default-mono-font-family:var(--font-mono);--default-mono-font-feature-settings:var(--font-mono--font-feature-settings);--default-mono-font-variation-settings:var(--font-mono--font-variation-settings)}}@layer base{*,:after,:before,::backdrop{box-sizing:border-box;border:0 solid;margin:0;padding:0}::file-selector-button{box-sizing:border-box;border:0 solid;margin:0;padding:0}html,:host{-webkit-text-size-adjust:100%;-moz-tab-size:4;tab-size:4;line-height:1.5;font-family:var(--default-font-family,ui-sans-serif,system-ui,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji");font-feature-settings:var(--default-font-feature-settings,normal);font-variation-settings:var(--default-font-variation-settings,normal);-webkit-tap-highlight-color:transparent}body{line-height:inherit}hr{height:0;color:inherit;border-top-width:1px}abbr:where([title]){-webkit-text-decoration:underline dotted;text-decoration:underline dotted}h1,h2,h3,h4,h5,h6{font-size:inherit;font-weight:inherit}a{color:inherit;-webkit-text-decoration:inherit;text-decoration:inherit}b,strong{font-weight:bolder}code,kbd,samp,pre{font-family:var(--default-mono-font-family,ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace);font-feature-settings:var(--default-mono-font-feature-settings,normal);font-variation-settings:var(--default-mono-font-variation-settings,normal);font-size:1em}small{font-size:80%}sub,sup{vertical-align:baseline;font-size:75%;line-height:0;position:relative}sub{bottom:-.25em}sup{top:-.5em}table{text-indent:0;border-color:inherit;border-collapse:collapse}:-moz-focusring{outline:auto}progress{vertical-align:baseline}summary{display:list-item}ol,ul,menu{list-style:none}img,svg,video,canvas,audio,iframe,embed,object{vertical-align:middle;display:block}img,video{max-width:100%;height:auto}button,input,select,optgroup,textarea{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}::file-selector-button{font:inherit;font-feature-settings:inherit;font-variation-settings:inherit;letter-spacing:inherit;color:inherit;opacity:1;background-color:#0000;border-radius:0}:where(select:is([multiple],[size])) optgroup{font-weight:bolder}:where(select:is([multiple],[size])) optgroup option{padding-inline-start:20px}::file-selector-button{margin-inline-end:4px}::placeholder{opacity:1;color:color-mix(in oklab,currentColor 50%,transparent)}textarea{resize:vertical}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-date-and-time-value{min-height:1lh;text-align:inherit}::-webkit-datetime-edit{display:inline-flex}::-webkit-datetime-edit-fields-wrapper{padding:0}::-webkit-datetime-edit{padding-block:0}::-webkit-datetime-edit-year-field{padding-block:0}::-webkit-datetime-edit-month-field{padding-block:0}::-webkit-datetime-edit-day-field{padding-block:0}::-webkit-datetime-edit-hour-field{padding-block:0}::-webkit-datetime-edit-minute-field{padding-block:0}::-webkit-datetime-edit-second-field{padding-block:0}::-webkit-datetime-edit-millisecond-field{padding-block:0}::-webkit-datetime-edit-meridiem-field{padding-block:0}:-moz-ui-invalid{box-shadow:none}button,input:where([type=button],[type=reset],[type=submit]){-webkit-appearance:button;-moz-appearance:button;appearance:button}::file-selector-button{-webkit-appearance:button;-moz-appearance:button;appearance:button}::-webkit-inner-spin-button{height:auto}::-webkit-outer-spin-button{height:auto}[hidden]:where(:not([hidden=until-found])){display:none!important}}@layer components;@layer utilities{.absolute{position:absolute}.relative{position:relative}.static{position:static}.inset-0{inset:calc(var(--spacing)*0)}.-mt-\[4\.9rem\]{margin-top:-4.9rem}.-mb-px{margin-bottom:-1px}.mb-1{margin-bottom:calc(var(--spacing)*1)}.mb-2{margin-bottom:calc(var(--spacing)*2)}.mb-4{margin-bottom:calc(var(--spacing)*4)}.mb-6{margin-bottom:calc(var(--spacing)*6)}.-ml-8{margin-left:calc(var(--spacing)*-8)}.flex{display:flex}.hidden{display:none}.inline-block{display:inline-block}.inline-flex{display:inline-flex}.table{display:table}.aspect-\[335\/376\]{aspect-ratio:335/376}.h-1{height:calc(var(--spacing)*1)}.h-1\.5{height:calc(var(--spacing)*1.5)}.h-2{height:calc(var(--spacing)*2)}.h-2\.5{height:calc(var(--spacing)*2.5)}.h-3{height:calc(var(--spacing)*3)}.h-3\.5{height:calc(var(--spacing)*3.5)}.h-14{height:calc(var(--spacing)*14)}.h-14\.5{height:calc(var(--spacing)*14.5)}.min-h-screen{min-height:100vh}.w-1{width:calc(var(--spacing)*1)}.w-1\.5{width:calc(var(--spacing)*1.5)}.w-2{width:calc(var(--spacing)*2)}.w-2\.5{width:calc(var(--spacing)*2.5)}.w-3{width:calc(var(--spacing)*3)}.w-3\.5{width:calc(var(--spacing)*3.5)}.w-\[448px\]{width:448px}.w-full{width:100%}.max-w-\[335px\]{max-width:335px}.max-w-none{max-width:none}.flex-1{flex:1}.shrink-0{flex-shrink:0}.translate-y-0{--tw-translate-y:calc(var(--spacing)*0);translate:var(--tw-translate-x)var(--tw-translate-y)}.transform{transform:var(--tw-rotate-x)var(--tw-rotate-y)var(--tw-rotate-z)var(--tw-skew-x)var(--tw-skew-y)}.flex-col{flex-direction:column}.flex-col-reverse{flex-direction:column-reverse}.items-center{align-items:center}.justify-center{justify-content:center}.justify-end{justify-content:flex-end}.gap-3{gap:calc(var(--spacing)*3)}.gap-4{gap:calc(var(--spacing)*4)}:where(.space-x-1>:not(:last-child)){--tw-space-x-reverse:0;margin-inline-start:calc(calc(var(--spacing)*1)*var(--tw-space-x-reverse));margin-inline-end:calc(calc(var(--spacing)*1)*calc(1 - var(--tw-space-x-reverse)))}.overflow-hidden{overflow:hidden}.rounded-full{border-radius:3.40282e38px}.rounded-sm{border-radius:var(--radius-sm)}.rounded-t-lg{border-top-left-radius:var(--radius-lg);border-top-right-radius:var(--radius-lg)}.rounded-br-lg{border-bottom-right-radius:var(--radius-lg)}.rounded-bl-lg{border-bottom-left-radius:var(--radius-lg)}.border{border-style:var(--tw-border-style);border-width:1px}.border-\[\#19140035\]{border-color:#19140035}.border-\[\#e3e3e0\]{border-color:#e3e3e0}.border-black{border-color:var(--color-black)}.border-transparent{border-color:#0000}.bg-\[\#1b1b18\]{background-color:#1b1b18}.bg-\[\#FDFDFC\]{background-color:#fdfdfc}.bg-\[\#dbdbd7\]{background-color:#dbdbd7}.bg-\[\#fff2f2\]{background-color:#fff2f2}.bg-white{background-color:var(--color-white)}.p-6{padding:calc(var(--spacing)*6)}.px-5{padding-inline:calc(var(--spacing)*5)}.py-1{padding-block:calc(var(--spacing)*1)}.py-1\.5{padding-block:calc(var(--spacing)*1.5)}.py-2{padding-block:calc(var(--spacing)*2)}.pb-12{padding-bottom:calc(var(--spacing)*12)}.text-sm{font-size:var(--text-sm);line-height:var(--tw-leading,var(--text-sm--line-height))}.text-\[13px\]{font-size:13px}.leading-\[20px\]{--tw-leading:20px;line-height:20px}.leading-normal{--tw-leading:var(--leading-normal);line-height:var(--leading-normal)}.font-medium{--tw-font-weight:var(--font-weight-medium);font-weight:var(--font-weight-medium)}.text-\[\#1b1b18\]{color:#1b1b18}.text-\[\#706f6c\]{color:#706f6c}.text-\[\#F53003\],.text-\[\#f53003\]{color:#f53003}.text-white{color:var(--color-white)}.underline{text-decoration-line:underline}.underline-offset-4{text-underline-offset:4px}.opacity-100{opacity:1}.shadow-\[0px_0px_1px_0px_rgba\(0\,0\,0\,0\.03\)\,0px_1px_2px_0px_rgba\(0\,0\,0\,0\.06\)\]{--tw-shadow:0px 0px 1px 0px var(--tw-shadow-color,#00000008),0px 1px 2px 0px var(--tw-shadow-color,#0000000f);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.shadow-\[inset_0px_0px_0px_1px_rgba\(26\,26\,0\,0\.16\)\]{--tw-shadow:inset 0px 0px 0px 1px var(--tw-shadow-color,#1a1a0029);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.\!filter{filter:var(--tw-blur,)var(--tw-brightness,)var(--tw-contrast,)var(--tw-grayscale,)var(--tw-hue-rotate,)var(--tw-invert,)var(--tw-saturate,)var(--tw-sepia,)var(--tw-drop-shadow,)!important}.filter{filter:var(--tw-blur,)var(--tw-brightness,)var(--tw-contrast,)var(--tw-grayscale,)var(--tw-hue-rotate,)var(--tw-invert,)var(--tw-saturate,)var(--tw-sepia,)var(--tw-drop-shadow,)}.transition-all{transition-property:all;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.transition-opacity{transition-property:opacity;transition-timing-function:var(--tw-ease,var(--default-transition-timing-function));transition-duration:var(--tw-duration,var(--default-transition-duration))}.delay-300{transition-delay:.3s}.duration-750{--tw-duration:.75s;transition-duration:.75s}.not-has-\[nav\]\:hidden:not(:has(:is(nav))){display:none}.before\:absolute:before{content:var(--tw-content);position:absolute}.before\:top-0:before{content:var(--tw-content);top:calc(var(--spacing)*0)}.before\:top-1\/2:before{content:var(--tw-content);top:50%}.before\:bottom-0:before{content:var(--tw-content);bottom:calc(var(--spacing)*0)}.before\:bottom-1\/2:before{content:var(--tw-content);bottom:50%}.before\:left-\[0\.4rem\]:before{content:var(--tw-content);left:.4rem}.before\:border-l:before{content:var(--tw-content);border-left-style:var(--tw-border-style);border-left-width:1px}.before\:border-\[\#e3e3e0\]:before{content:var(--tw-content);border-color:#e3e3e0}@media (hover:hover){.hover\:border-\[\#1915014a\]:hover{border-color:#1915014a}.hover\:border-\[\#19140035\]:hover{border-color:#19140035}.hover\:border-black:hover{border-color:var(--color-black)}.hover\:bg-black:hover{background-color:var(--color-black)}}@media (width>=64rem){.lg\:-mt-\[6\.6rem\]{margin-top:-6.6rem}.lg\:mb-0{margin-bottom:calc(var(--spacing)*0)}.lg\:mb-6{margin-bottom:calc(var(--spacing)*6)}.lg\:-ml-px{margin-left:-1px}.lg\:ml-0{margin-left:calc(var(--spacing)*0)}.lg\:block{display:block}.lg\:aspect-auto{aspect-ratio:auto}.lg\:w-\[438px\]{width:438px}.lg\:max-w-4xl{max-width:var(--container-4xl)}.lg\:grow{flex-grow:1}.lg\:flex-row{flex-direction:row}.lg\:justify-center{justify-content:center}.lg\:rounded-t-none{border-top-left-radius:0;border-top-right-radius:0}.lg\:rounded-tl-lg{border-top-left-radius:var(--radius-lg)}.lg\:rounded-r-lg{border-top-right-radius:var(--radius-lg);border-bottom-right-radius:var(--radius-lg)}.lg\:rounded-br-none{border-bottom-right-radius:0}.lg\:p-8{padding:calc(var(--spacing)*8)}.lg\:p-20{padding:calc(var(--spacing)*20)}}@media (prefers-color-scheme:dark){.dark\:block{display:block}.dark\:hidden{display:none}.dark\:border-\[\#3E3E3A\]{border-color:#3e3e3a}.dark\:border-\[\#eeeeec\]{border-color:#eeeeec}.dark\:bg-\[\#0a0a0a\]{background-color:#0a0a0a}.dark\:bg-\[\#1D0002\]{background-color:#1d0002}.dark\:bg-\[\#3E3E3A\]{background-color:#3e3e3a}.dark\:bg-\[\#161615\]{background-color:#161615}.dark\:bg-\[\#eeeeec\]{background-color:#eeeeec}.dark\:text-\[\#1C1C1A\]{color:#1c1c1a}.dark\:text-\[\#A1A09A\]{color:#a1a09a}.dark\:text-\[\#EDEDEC\]{color:#ededec}.dark\:text-\[\#F61500\]{color:#f61500}.dark\:text-\[\#FF4433\]{color:#f43}.dark\:shadow-\[inset_0px_0px_0px_1px_\#fffaed2d\]{--tw-shadow:inset 0px 0px 0px 1px var(--tw-shadow-color,#fffaed2d);box-shadow:var(--tw-inset-shadow),var(--tw-inset-ring-shadow),var(--tw-ring-offset-shadow),var(--tw-ring-shadow),var(--tw-shadow)}.dark\:before\:border-\[\#3E3E3A\]:before{content:var(--tw-content);border-color:#3e3e3a}@media (hover:hover){.dark\:hover\:border-\[\#3E3E3A\]:hover{border-color:#3e3e3a}.dark\:hover\:border-\[\#62605b\]:hover{border-color:#62605b}.dark\:hover\:border-white:hover{border-color:var(--color-white)}.dark\:hover\:bg-white:hover{background-color:var(--color-white)}}}@starting-style{.starting\:translate-y-4{--tw-translate-y:calc(var(--spacing)*4);translate:var(--tw-translate-x)var(--tw-translate-y)}}@starting-style{.starting\:translate-y-6{--tw-translate-y:calc(var(--spacing)*6);translate:var(--tw-translate-x)var(--tw-translate-y)}}@starting-style{.starting\:opacity-0{opacity:0}}}@keyframes spin{to{transform:rotate(360deg)}}@keyframes ping{75%,to{opacity:0;transform:scale(2)}}@keyframes pulse{50%{opacity:.5}}@keyframes bounce{0%,to{animation-timing-function:cubic-bezier(.8,0,1,1);transform:translateY(-25%)}50%{animation-timing-function:cubic-bezier(0,0,.2,1);transform:none}}@property --tw-translate-x{syntax:"*";inherits:false;initial-value:0}@property --tw-translate-y{syntax:"*";inherits:false;initial-value:0}@property --tw-translate-z{syntax:"*";inherits:false;initial-value:0}@property --tw-rotate-x{syntax:"*";inherits:false;initial-value:rotateX(0)}@property --tw-rotate-y{syntax:"*";inherits:false;initial-value:rotateY(0)}@property --tw-rotate-z{syntax:"*";inherits:false;initial-value:rotateZ(0)}@property --tw-skew-x{syntax:"*";inherits:false;initial-value:skewX(0)}@property --tw-skew-y{syntax:"*";inherits:false;initial-value:skewY(0)}@property --tw-space-x-reverse{syntax:"*";inherits:false;initial-value:0}@property --tw-border-style{syntax:"*";inherits:false;initial-value:solid}@property --tw-leading{syntax:"*";inherits:false}@property --tw-font-weight{syntax:"*";inherits:false}@property --tw-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-shadow-color{syntax:"*";inherits:false}@property --tw-inset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-shadow-color{syntax:"*";inherits:false}@property --tw-ring-color{syntax:"*";inherits:false}@property --tw-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-inset-ring-color{syntax:"*";inherits:false}@property --tw-inset-ring-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-ring-inset{syntax:"*";inherits:false}@property --tw-ring-offset-width{syntax:"<length>";inherits:false;initial-value:0}@property --tw-ring-offset-color{syntax:"*";inherits:false;initial-value:#fff}@property --tw-ring-offset-shadow{syntax:"*";inherits:false;initial-value:0 0 #0000}@property --tw-blur{syntax:"*";inherits:false}@property --tw-brightness{syntax:"*";inherits:false}@property --tw-contrast{syntax:"*";inherits:false}@property --tw-grayscale{syntax:"*";inherits:false}@property --tw-hue-rotate{syntax:"*";inherits:false}@property --tw-invert{syntax:"*";inherits:false}@property --tw-opacity{syntax:"*";inherits:false}@property --tw-saturate{syntax:"*";inherits:false}@property --tw-sepia{syntax:"*";inherits:false}@property --tw-drop-shadow{syntax:"*";inherits:false}@property --tw-duration{syntax:"*";inherits:false}@property --tw-content{syntax:"*";inherits:false;initial-value:""}
            </style>
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] min-h-screen flex flex-col overflow-x-hidden">

@include('components.header')

    {{-- CARRUSEL RESPONSIVO --}}
    <main class="w-full flex-1">
        <div id="heroCarousel" class="relative w-full overflow-hidden select-none">
            <div id="carouselTrack" class="flex transition-transform duration-700 ease-in-out">
                {{-- Imagen 1 --}}
                <div class="w-full shrink-0">
                    <div
                        class="hero-section w-full h-[320px] sm:h-[480px] lg:h-[750px] relative"
                        style="background: url('{{ asset('images/hero1.png') }}') no-repeat center center; background-size: cover;"
                    >
                        <div class="hero-overlay"></div>
                    </div>
                </div>

                {{-- Imagen 2 --}}
                <div class="w-full shrink-0">
                    <div
                        class="hero-section w-full h-[320px] sm:h-[480px] lg:h-[750px] relative"
                        style="background: url('{{ asset('images/hero2.png') }}') no-repeat center center; background-size: cover;"
                    >
                        <div class="hero-overlay"></div>
                    </div>
                </div>

                {{-- Imagen 3 --}}
                <div class="w-full shrink-0">
                    <div
                        class="hero-section w-full h-[320px] sm:h-[480px] lg:h-[750px] relative"
                        style="background: url('{{ asset('images/hero3.png') }}') no-repeat center center; background-size: cover;"
                    >
                        <div class="hero-overlay"></div>
                    </div>
                </div>
            </div>

            {{-- Botón anterior --}}
            <button
                type="button"
                id="prevSlide"
                aria-label="Anterior"
                class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/75 text-white w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center text-sm sm:text-base transition"
            >
                &#10094;
            </button>

            {{-- Botón siguiente --}}
            <button
                type="button"
                id="nextSlide"
                aria-label="Siguiente"
                class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 bg-black/50 hover:bg-black/75 text-white w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center text-sm sm:text-base transition"
            >
                &#10095;
            </button>

            {{-- Botón CTA inferior izquierda --}}
            <a
                href="#tienda"
                class="absolute bottom-10 left-4 sm:bottom-8 sm:left-8 lg:bottom-12 lg:left-12 z-20 inline-flex items-center gap-2 bg-[#e03131] hover:bg-[#c92a2a] text-white font-semibold text-sm sm:text-base px-5 py-2.5 sm:px-7 sm:py-3.5 rounded-full shadow-lg transition duration-200"
            >
                <span>Obtén tu LifeCard</span>
                <span aria-hidden="true">&rarr;</span>
            </a>

            {{-- Indicadores inferiores --}}
            <div class="absolute bottom-3 sm:bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                <button type="button" data-slide="0" aria-label="Diapositiva 1" class="carousel-dot w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-white"></button>
                <button type="button" data-slide="1" aria-label="Diapositiva 2" class="carousel-dot w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-white/50"></button>
                <button type="button" data-slide="2" aria-label="Diapositiva 3" class="carousel-dot w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-white/50"></button>
            </div>
        </div>
    </main>
    {{-- SECCIÓN: LO QUE OFRECEMOS + TARJETAS VISUALES --}}
<section id="como-funciona" class="w-full bg-[#111211] text-white py-16 sm:py-24 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-6xl mx-auto">

        {{-- Encabezado editorial --}}
        <div class="max-w-3xl">
            <p class="text-[11px] sm:text-xs font-semibold tracking-[0.22em] uppercase text-[#e03131] mb-4">
                Lo que ofrecemos
            </p>

            <h2 class="text-3xl sm:text-5xl lg:text-[56px] font-bold tracking-tight leading-[1.08] text-white">
                Todo lo que un primer respondiente
                <span class="block text-[#e03131]">necesita &ndash; en un solo escaneo.</span>
            </h2>

            <p class="mt-5 text-base sm:text-lg leading-relaxed text-[#9e9d99] max-w-2xl">
                Tu <strong class="font-medium text-white">LifeCard</strong> lleva un perfil completo de emergencia. En el momento en que alguien lo escanea, tiene todo lo necesario para actuar, al instante.
            </p>
        </div>

        <div class="mt-10 mb-10 h-px w-full bg-white/10"></div>

        {{-- Grid de 8 tarjetas visuales (4 columnas en escritorio, 2 en tablet, 1 en móvil) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            {{-- 1. Identificación rápida --}}
            <div class="group rounded-2xl bg-[#181918] hover:bg-[#1e201f] border border-white/[0.06] hover:border-white/15 p-6 sm:p-7 min-h-[210px] flex flex-col justify-between transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-white/[0.04] flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="7" width="30" height="22" rx="4" fill="#E8EEF5"/>
                        <circle cx="11.5" cy="15.5" r="3" fill="#4C78A8"/>
                        <path d="M6.5 23.5C6.5 20.8 8.7 19 11.5 19C14.3 19 16.5 20.8 16.5 23.5" fill="#4C78A8"/>
                        <rect x="20" y="13" width="9" height="2.2" rx="1.1" fill="#8FA3B8"/>
                        <rect x="20" y="17.5" width="6.5" height="2" rx="1" fill="#A9BACB"/>
                        <path d="M22.5 21.5C22.5 21.5 20.5 23.2 20.5 24.7C20.5 25.8 21.4 26.7 22.5 26.7C23.6 26.7 24.5 25.8 24.5 24.7C24.5 23.2 22.5 21.5 22.5 21.5Z" fill="#E03131"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-[17px] font-semibold text-white leading-snug">
                        Identificación rápida
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm leading-relaxed text-[#8a8985]">
                        Nombre, fotografía, edad y grupo sanguíneo visibles al instante.
                    </p>
                </div>
            </div>

            {{-- 2. Información médica crítica --}}
            <div class="group rounded-2xl bg-[#181918] hover:bg-[#1e201f] border border-white/[0.06] hover:border-white/15 p-6 sm:p-7 min-h-[210px] flex flex-col justify-between transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-white/[0.04] flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="8" y="5" width="20" height="26" rx="3" fill="#EDF7ED"/>
                        <rect x="13" y="3" width="10" height="4" rx="2" fill="#829AB1"/>
                        <path d="M18 10.5V15.5M15.5 13H20.5" stroke="#E03131" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M11.5 21H14.5L16 18.5L18 23.5L19.5 21H24.5" stroke="#E03131" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="13" cy="27" r="1.5" fill="#9775FA"/>
                        <circle cx="18" cy="27" r="1.5" fill="#4DABF7"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-[17px] font-semibold text-white leading-snug">
                        Información médica crítica
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm leading-relaxed text-[#8a8985]">
                        Condiciones médicas, medicamentos actuales y alergias relevantes.
                    </p>
                </div>
            </div>

            {{-- 3. Llamada de un solo toque --}}
            <div class="group rounded-2xl bg-[#181918] hover:bg-[#1e201f] border border-white/[0.06] hover:border-white/15 p-6 sm:p-7 min-h-[210px] flex flex-col justify-between transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-white/[0.04] flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.5 9C13.3 9 14 9.5 14.3 10.2L15.6 13.3C15.9 14 15.7 14.8 15.1 15.3L13.5 16.7C14.7 19.1 16.9 21.3 19.3 22.5L20.7 20.9C21.2 20.3 22 20.1 22.7 20.4L25.8 21.7C26.5 22 27 22.7 27 23.5V25.5C27 26.6 26.1 27.5 25 27.5C15.6 27.5 8.5 20.4 8.5 11C8.5 9.9 9.4 9 10.5 9H12.5Z" fill="#40C057"/>
                        <path d="M21 10C23.8 10.4 26 12.6 26.4 15.4" stroke="#40C057" stroke-width="2" stroke-linecap="round"/>
                        <path d="M21.5 6.5C26 7.1 29.4 10.5 30 15" stroke="#40C057" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-[17px] font-semibold text-white leading-snug">
                        Llamada de un solo toque
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm leading-relaxed text-[#8a8985]">
                        Acceso directo para marcar a tus contactos de emergencia sin perder tiempo.
                    </p>
                </div>
            </div>

            {{-- 4. Ambulancia de un solo toque --}}
            <div class="group rounded-2xl bg-[#181918] hover:bg-[#1e201f] border border-white/[0.06] hover:border-white/15 p-6 sm:p-7 min-h-[210px] flex flex-col justify-between transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-white/[0.04] flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 8.5H21" stroke="#339AF0" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M18 6.5V9.5" stroke="#FA5252" stroke-width="2.2" stroke-linecap="round"/>
                        <rect x="5" y="13" width="18" height="11" rx="2.5" fill="#F1F3F5"/>
                        <path d="M23 16H28.5L31 19.5V24H23V16Z" fill="#DEE2E6"/>
                        <path d="M14 16.5V20.5M12 18.5H16" stroke="#E03131" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="11" cy="25" r="3" fill="#343A40"/>
                        <circle cx="26.5" cy="25" r="3" fill="#343A40"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-[17px] font-semibold text-white leading-snug">
                        Ambulancia de un solo toque
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm leading-relaxed text-[#8a8985]">
                        Marcación rápida a servicios de emergencia con un solo toque.
                    </p>
                </div>
            </div>

            {{-- 5. Hospitales cercanos --}}
            <div class="group rounded-2xl bg-[#181918] hover:bg-[#1e201f] border border-white/[0.06] hover:border-white/15 p-6 sm:p-7 min-h-[210px] flex flex-col justify-between transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-white/[0.04] flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="7" y="9" width="16" height="18" rx="2.5" fill="#A5D8FF"/>
                        <path d="M15 13V17M13 15H17" stroke="#E03131" stroke-width="2" stroke-linecap="round"/>
                        <rect x="13" y="21" width="4" height="6" fill="#4DABF7"/>
                        <path d="M25.5 14C22.7 14 20.5 16.2 20.5 19C20.5 22.8 25.5 28 25.5 28C25.5 28 30.5 22.8 30.5 19C30.5 16.2 28.3 14 25.5 14Z" fill="#E03131"/>
                        <circle cx="25.5" cy="19" r="1.8" fill="#FFFFFF"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-[17px] font-semibold text-white leading-snug">
                        Hospitales cercanos
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm leading-relaxed text-[#8a8985]">
                        Consulta rápida de centros médicos y hospitales próximos al lugar.
                    </p>
                </div>
            </div>

            {{-- 6. Alertas SMS --}}
            <div class="group rounded-2xl bg-[#181918] hover:bg-[#1e201f] border border-white/[0.06] hover:border-white/15 p-6 sm:p-7 min-h-[210px] flex flex-col justify-between transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-white/[0.04] flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="10" y="7" width="13" height="22" rx="2.5" fill="#343A40"/>
                        <circle cx="17.5" cy="18" r="4.5" fill="#40C057"/>
                        <circle cx="24.5" cy="11.5" r="4.5" fill="#FAB005"/>
                        <path d="M24.5 9.5V12M24.5 13.8V13.9" stroke="#212529" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-[17px] font-semibold text-white leading-snug">
                        Alertas SMS
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm leading-relaxed text-[#8a8985]">
                        Notificación automática por mensaje a tus contactos cada vez que se escanee tu código.
                    </p>
                </div>
            </div>

            {{-- 7. Detalles del seguro --}}
            <div class="group rounded-2xl bg-[#181918] hover:bg-[#1e201f] border border-white/[0.06] hover:border-white/15 p-6 sm:p-7 min-h-[210px] flex flex-col justify-between transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-white/[0.04] flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="9" y="6" width="18" height="24" rx="2.5" fill="#F8F9FA"/>
                        <path d="M18 11L22.5 13V17.5C22.5 20.5 20.5 22.8 18 23.5C15.5 22.8 13.5 20.5 13.5 17.5V13L18 11Z" fill="#4C78A8"/>
                        <path d="M16.2 17.2L17.5 18.5L20 16" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-[17px] font-semibold text-white leading-snug">
                        Detalles del seguro
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm leading-relaxed text-[#8a8985]">
                        Póliza, aseguradora y datos clave listos para atención médica.
                    </p>
                </div>
            </div>

            {{-- 8. Compartición de ubicación --}}
            <div class="group rounded-2xl bg-[#181918] hover:bg-[#1e201f] border border-white/[0.06] hover:border-white/15 p-6 sm:p-7 min-h-[210px] flex flex-col justify-between transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-white/[0.04] flex items-center justify-center mb-6">
                    <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 15L14.5 12L21.5 15L29 12V26L21.5 29L14.5 26L7 29V15Z" fill="#D3F9D8"/>
                        <path d="M22.5 8C19.7 8 17.5 10.2 17.5 13C17.5 16.8 22.5 22 22.5 22C22.5 22 27.5 16.8 27.5 13C27.5 10.2 25.3 8 22.5 8Z" fill="#E03131"/>
                        <circle cx="22.5" cy="13" r="1.8" fill="#FFFFFF"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-[17px] font-semibold text-white leading-snug">
                        Compartición de ubicación
                    </h3>
                    <p class="mt-2 text-xs sm:text-sm leading-relaxed text-[#8a8985]">
                        Comparte tu ubicación con tus contactos de emergencia al momento del escaneo.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- SECCIÓN: CÓMO TENER TU PULSERA EN 3 PASOS --}}
<section id="tres-pasos" class="w-full bg-[#111211] text-white py-16 sm:py-24 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-6xl mx-auto">

        {{-- Encabezado de sección --}}
        <div class="max-w-3xl mb-12 sm:mb-14">
            <p class="text-[11px] sm:text-xs font-semibold tracking-[0.22em] uppercase text-[#e03131] mb-4">
                Así de simple
            </p>

            <h2 class="text-3xl sm:text-5xl font-bold tracking-tight leading-[1.1] text-white">
                Ten tu pulsera lista en
                <span class="text-[#e03131]">tres sencillos pasos.</span>
            </h2>

            <p class="mt-4 text-base sm:text-lg leading-relaxed text-[#9e9d99] max-w-2xl">
                Configura tu protección en minutos y llévala siempre contigo sin complicaciones.
            </p>
        </div>

        {{-- Grid de 3 pasos (1 columna en móvil, 3 en escritorio) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- PASO UNO --}}
            <article class="rounded-3xl bg-[#161716] border border-white/[0.07] hover:border-white/15 p-6 sm:p-8 flex flex-col justify-between transition duration-200">
                {{-- Recuadro visual superior --}}
                <div class="w-full h-52 sm:h-56 rounded-2xl bg-[#121312] border border-white/[0.04] flex items-center justify-center p-4 mb-8">
                    <svg class="w-full max-w-[270px] h-auto" viewBox="0 0 280 165" fill="none" xmlns="http://www.w3.org/2000/svg">
                        {{-- Tarjeta izquierda: Pulsera --}}
                        <rect x="14" y="24" width="72" height="114" rx="12" fill="#C9C9C9"/>
                        <ellipse cx="50" cy="70" rx="22" ry="10" stroke="#E03131" stroke-width="2.2"/>
                        <circle cx="50" cy="70" r="4" fill="#E03131"/>
                        <text x="50" y="106" text-anchor="middle" fill="#3A3A3A" font-size="10" font-weight="600" font-family="sans-serif">Pulsera</text>
                        <circle cx="80" cy="28" r="10" fill="#E03131"/>
                        <path d="M76.5 28.2L79 30.7L83.8 25.8" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>

                        {{-- Tarjeta central: Edición especial / Más popular --}}
                        <rect x="96" y="16" width="88" height="126" rx="14" fill="#E6E6E6" stroke="#E03131" stroke-width="1.5"/>
                        <rect x="108" y="8" width="64" height="16" rx="8" fill="#E03131"/>
                        <text x="140" y="19" text-anchor="middle" fill="#FFFFFF" font-size="8.5" font-weight="700" font-family="sans-serif">MÁS POPULAR</text>
                        <rect x="122" y="34" width="36" height="62" rx="12" stroke="#E03131" stroke-width="2"/>
                        <circle cx="140" cy="65" r="15" fill="#D4D4D4"/>
                        <ellipse cx="140" cy="65" rx="6" ry="3" fill="#E03131"/>
                        <text x="140" y="122" text-anchor="middle" fill="#2B2B2B" font-size="10.5" font-weight="700" font-family="sans-serif">LifeBand</text>

                        {{-- Tarjeta derecha: Accesorio extra --}}
                        <rect x="194" y="24" width="72" height="114" rx="12" fill="#B8B8B8"/>
                        <circle cx="230" cy="68" r="20" stroke="#E03131" stroke-width="2"/>
                        <path d="M223 73C223 68.5 226.2 66 230 66C233.8 66 237 68.5 237 73C237 75.5 234.5 76.5 230 76.5C225.5 76.5 223 75.5 223 73Z" fill="#E03131" fill-opacity="0.75"/>
                        <text x="230" y="106" text-anchor="middle" fill="#3A3A3A" font-size="9.5" font-weight="600" font-family="sans-serif">Kit extra</text>
                    </svg>
                </div>

                {{-- Texto del paso --}}
                <div>
                    <div class="flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] uppercase text-[#e03131] mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#e03131]"></span>
                        <span>Paso uno</span>
                    </div>

                    <h3 class="text-2xl sm:text-[26px] font-bold tracking-tight text-white">
                        Ordena tu pulsera
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-[#8a8985]">
                        Elige el modelo de tu pulsera LifeCard en nuestra tienda. Llegará en pocos días, fabricada con materiales resistentes para acompañarte todos los días.
                    </p>
                </div>
            </article>

            {{-- PASO DOS --}}
            <article class="rounded-3xl bg-[#161716] border border-white/[0.07] hover:border-white/15 p-6 sm:p-8 flex flex-col justify-between transition duration-200">
                {{-- Recuadro visual superior --}}
                <div class="w-full h-52 sm:h-56 rounded-2xl bg-[#121312] border border-white/[0.04] flex items-center justify-center p-4 mb-8">
                    <svg class="w-full max-w-[270px] h-auto" viewBox="0 0 280 165" fill="none" xmlns="http://www.w3.org/2000/svg">
                        {{-- Marco de perfil / teléfono --}}
                        <rect x="96" y="14" width="88" height="138" rx="16" stroke="#E03131" stroke-opacity="0.45" stroke-width="1.5"/>
                        <rect x="104" y="24" width="72" height="118" rx="10" fill="#B8B8B8"/>
                        <circle cx="140" cy="52" r="14" stroke="#E03131" stroke-width="2"/>
                        <circle cx="140" cy="49" r="5" stroke="#E03131" stroke-width="1.5"/>
                        <path d="M131 61C132.5 57.5 136 56 140 56C144 56 147.5 57.5 149 61" stroke="#E03131" stroke-width="1.5" stroke-linecap="round"/>

                        {{-- Líneas de datos --}}
                        <rect x="115" y="76" width="50" height="5" rx="2.5" fill="#E03131" fill-opacity="0.65"/>
                        <rect x="115" y="87" width="42" height="4" rx="2" fill="#8C8C8C"/>
                        <rect x="115" y="96" width="50" height="4" rx="2" fill="#8C8C8C"/>

                        {{-- Bloque inferior de contactos --}}
                        <rect x="113" y="109" width="54" height="22" rx="6" stroke="#E03131" stroke-opacity="0.5" stroke-width="1.2"/>
                        <circle cx="123" cy="120" r="4" fill="#E03131" fill-opacity="0.7"/>
                        <rect x="131" y="117" width="28" height="3" rx="1.5" fill="#8C8C8C"/>
                        <rect x="131" y="123" width="20" height="3" rx="1.5" fill="#8C8C8C"/>

                        {{-- Badge de tiempo --}}
                        <rect x="64" y="108" width="46" height="24" rx="7" fill="#E03131"/>
                        <text x="87" y="124" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="700" font-family="sans-serif">3 min</text>

                        {{-- Insignia de verificación --}}
                        <circle cx="192" cy="46" r="17" stroke="#E03131" stroke-opacity="0.35" stroke-width="1.5"/>
                        <circle cx="192" cy="46" r="12" fill="#3B1617"/>
                        <path d="M187.5 46.2L190.5 49.2L196.5 43.2" stroke="#E03131" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                {{-- Texto del paso --}}
                <div>
                    <div class="flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] uppercase text-[#e03131] mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#e03131]"></span>
                        <span>Paso dos</span>
                    </div>

                    <h3 class="text-2xl sm:text-[26px] font-bold tracking-tight text-white">
                        Crea tu perfil
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-[#8a8985]">
                        Escanea el codigo Qr que acompaña a tu pulsera para registrar tus datos personales, condiciones médicas, alergias y contactos de emergencia en nuestro portal. Toma menos de 3 minutos.
                    </p>
                </div>
            </article>

            {{-- PASO TRES --}}
            <article class="rounded-3xl bg-[#161716] border border-white/[0.07] hover:border-white/15 p-6 sm:p-8 flex flex-col justify-between transition duration-200">
                {{-- Recuadro visual superior --}}
                <div class="w-full h-52 sm:h-56 rounded-2xl bg-[#121312] border border-white/[0.04] flex items-center justify-center p-4 mb-8">
                    <svg class="w-full max-w-[270px] h-auto" viewBox="0 0 280 165" fill="none" xmlns="http://www.w3.org/2000/svg">
                        {{-- Etiquetas de ventajas --}}
                        <rect x="14" y="24" width="96" height="22" rx="6" fill="#2A1415" stroke="#E03131" stroke-opacity="0.35"/>
                        <text x="62" y="38" text-anchor="middle" fill="#E03131" font-size="8.5" font-weight="600" font-family="sans-serif">Sin instalar apps</text>

                        <rect x="14" y="54" width="96" height="22" rx="6" fill="#1E1F1E" stroke="#FFFFFF" stroke-opacity="0.08"/>
                        <text x="62" y="68" text-anchor="middle" fill="#9E9D99" font-size="8.5" font-weight="600" font-family="sans-serif">Sin batería</text>

                        <rect x="14" y="84" width="96" height="22" rx="6" fill="#1E1F1E" stroke="#FFFFFF" stroke-opacity="0.08"/>
                        <text x="62" y="98" text-anchor="middle" fill="#9E9D99" font-size="8.5" font-weight="600" font-family="sans-serif">Siempre lista</text>

                        {{-- Ondas de lectura / NFC --}}
                        <circle cx="176" cy="82" r="28" stroke="#E03131" stroke-opacity="0.2" stroke-dasharray="4 4"/>
                        <circle cx="176" cy="82" r="42" stroke="#E03131" stroke-opacity="0.12" stroke-dasharray="4 4"/>

                        {{-- Pulsera / etiqueta central --}}
                        <rect x="148" y="62" width="56" height="40" rx="12" fill="#221213" stroke="#E03131" stroke-width="1.6"/>
                        <path d="M167 82C169.5 77.5 173.5 77.5 176 82C178.5 86.5 182.5 86.5 185 82" stroke="#E03131" stroke-width="2" stroke-linecap="round"/>

                        {{-- Línea hacia teléfono --}}
                        <line x1="208" y1="82" x2="228" y2="82" stroke="#E03131" stroke-width="1.5" stroke-dasharray="3 3"/>

                        {{-- Teléfono receptor --}}
                        <rect x="230" y="48" width="34" height="68" rx="7" fill="#2B2C2B" stroke="#E03131" stroke-opacity="0.5"/>
                        <rect x="235" y="58" width="24" height="6" rx="2" fill="#E03131" fill-opacity="0.65"/>
                        <rect x="235" y="69" width="18" height="4" rx="2" fill="#7A7A7A"/>
                        <rect x="235" y="77" width="22" height="4" rx="2" fill="#7A7A7A"/>
                    </svg>
                </div>

                {{-- Texto del paso --}}
                <div>
                    <div class="flex items-center gap-2 text-[11px] font-semibold tracking-[0.18em] uppercase text-[#e03131] mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#e03131]"></span>
                        <span>Paso tres</span>
                    </div>

                    <h3 class="text-2xl sm:text-[26px] font-bold tracking-tight text-white">
                        Póntala y olvídalo
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-[#8a8985]">
                        Tu pulsera ya queda vinculada a tu perfil. No necesita aplicación, batería ni recargas: solo úsala y mantendrá tu información disponible cuando haga falta.
                    </p>
                </div>
            </article>

        </div>
    </div>
</section>

{{-- SECCIÓN: TIENDA / PRODUCTOS LIFECARD --}}
<section id="tienda" class="w-full bg-[#111211] text-white py-16 sm:py-24 px-4 sm:px-6 border-t border-white/10">
    <div class="max-w-6xl mx-auto">

        {{-- Encabezado de sección --}}
        <div class="max-w-3xl mb-12 sm:mb-14">
            <p class="text-[11px] sm:text-xs font-semibold tracking-[0.22em] uppercase text-[#e03131] mb-4">
                Tienda oficial
            </p>

            <h2 class="text-3xl sm:text-5xl font-bold tracking-tight leading-[1.1] text-white">
                Elige tu <span class="text-[#e03131]">LifeCard</span> ideal.
            </h2>

            <p class="mt-4 text-base sm:text-lg leading-relaxed text-[#9e9d99] max-w-2xl">
                Pulseras, etiquetas y accesorios de identificación de emergencia listos para vincularse a tu perfil en minutos.
            </p>
        </div>

        {{-- Grid de productos (1 col móvil, 2 col tablet, 4 col escritorio) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            {{-- PRODUCTO 1 --}}
            <article class="rounded-2xl bg-[#181918] border border-white/[0.06] overflow-hidden flex flex-col justify-between">
                <div>
                    {{-- Espacio para imagen del producto 1 --}}
                    <div class="relative aspect-[4/5] w-full bg-white overflow-hidden">
                        <img
                            src="{{ asset('images/pulsera-en-uso.png') }}"
                            alt="LifeCard One - Pulsera de identificación"
                            class="w-full h-full object-cover object-center"
                        />

                        {{-- Botón superior derecho (guardar / favorito) --}}
                        <button
                            type="button"
                            aria-label="Guardar producto"
                            class="absolute top-3 right-3 w-7 h-7 rounded-md bg-white/95 hover:bg-white text-[#181918] shadow-sm flex items-center justify-center transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                        </button>
                    </div>

                    {{-- Información del producto --}}
                    <div class="p-5 pb-3">
                        <h3 class="text-base font-bold text-white leading-snug line-clamp-2">
                            LifeCard One &ndash; Pulsera de identificación de emergencia
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-[#8a8985] line-clamp-2">
                            Pulsera resistente de uso diario con acceso rápido a tu perfil médico y contactos.
                        </p>
                    </div>
                </div>

                {{-- Precio y acciones --}}
                <div class="px-5 pb-5 pt-2">
                    <div class="flex items-baseline gap-2 mb-4">
                        <span class="text-lg font-extrabold text-white">$399</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <button
                            type="button"
                            class="rounded-full bg-[#242625] hover:bg-[#2f3230] text-white text-[10px] sm:text-[11px] font-bold tracking-wider uppercase py-2.5 px-2 leading-tight text-center transition cursor-pointer"
                        >
                            Añadir al carrito
                        </button>

                        <button
                            type="button"
                            class="rounded-full bg-[#e03131] hover:bg-[#c92a2a] text-white text-[10px] sm:text-[11px] font-bold tracking-wider uppercase py-2.5 px-2 leading-tight text-center flex items-center justify-center transition cursor-pointer"
                        >
                            Comprar ahora
                        </button>
                    </div>
                </div>
            </article>

            {{-- PRODUCTO 2 --}}
            <article class="rounded-2xl bg-[#181918] border border-white/[0.06] overflow-hidden flex flex-col justify-between">
                <div>
                    {{-- Espacio para imagen del producto 2 --}}
                    <div class="relative aspect-[4/5] w-full bg-white overflow-hidden">
                        <img
                            src="{{ asset('images/pulsera-en-uso.png') }}"
                            alt="LifeCard Strap - Etiqueta para correa o reloj"
                            class="w-full h-full object-cover object-center"
                        />

                        <button
                            type="button"
                            aria-label="Guardar producto"
                            class="absolute top-3 right-3 w-7 h-7 rounded-md bg-white/95 hover:bg-white text-[#181918] shadow-sm flex items-center justify-center transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 pb-3">
                        <h3 class="text-base font-bold text-white leading-snug line-clamp-2">
                            LifeCard Strap &ndash; Etiqueta de emergencia para correas
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-[#8a8985] line-clamp-2">
                            Diseño compacto y ligero compatible con relojes deportivos y correas cotidianas.
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-2">
                    <div class="flex items-baseline gap-2 mb-4">
                        <span class="text-lg font-extrabold text-white">$399</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <button
                            type="button"
                            class="rounded-full bg-[#242625] hover:bg-[#2f3230] text-white text-[10px] sm:text-[11px] font-bold tracking-wider uppercase py-2.5 px-2 leading-tight text-center transition cursor-pointer"
                        >
                            Añadir al carrito
                        </button>

                        <button
                            type="button"
                            class="rounded-full bg-[#e03131] hover:bg-[#c92a2a] text-white text-[10px] sm:text-[11px] font-bold tracking-wider uppercase py-2.5 px-2 leading-tight text-center flex items-center justify-center transition cursor-pointer"
                        >
                            Comprar ahora
                        </button>
                    </div>
                </div>
            </article>

            {{-- PRODUCTO 3 --}}
            <article class="rounded-2xl bg-[#181918] border border-white/[0.06] overflow-hidden flex flex-col justify-between">
                <div>
                    {{-- Espacio para imagen del producto 3 --}}
                    <div class="relative aspect-[4/5] w-full bg-white overflow-hidden">
                        <img
                            src="{{ asset('images/pulcera.png') }}"
                            alt="LifeCard Adjust - Pulsera ajustable"
                            class="w-full h-full object-cover object-center"
                        />

                        <button
                            type="button"
                            aria-label="Guardar producto"
                            class="absolute top-3 right-3 w-7 h-7 rounded-md bg-white/95 hover:bg-white text-[#181918] shadow-sm flex items-center justify-center transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 pb-3">
                        <h3 class="text-base font-bold text-white leading-snug line-clamp-2">
                            LifeCard Adjust &ndash; Pulsera ajustable de identificación
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-[#8a8985] line-clamp-2">
                            Ajuste cómodo para distintos tamaños de muñeca, ideal para actividad física o rutina diaria.
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-2">
                    <div class="flex items-baseline gap-2 mb-4">
                        <span class="text-lg font-extrabold text-white">$399</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <button
                            type="button"
                            class="rounded-full bg-[#242625] hover:bg-[#2f3230] text-white text-[10px] sm:text-[11px] font-bold tracking-wider uppercase py-2.5 px-2 leading-tight text-center transition cursor-pointer"
                        >
                            Añadir al carrito
                        </button>

                        <button
                            type="button"
                            class="rounded-full bg-[#e03131] hover:bg-[#c92a2a] text-white text-[10px] sm:text-[11px] font-bold tracking-wider uppercase py-2.5 px-2 leading-tight text-center flex items-center justify-center transition cursor-pointer"
                        >
                            Comprar ahora
                        </button>
                    </div>
                </div>
            </article>

            {{-- PRODUCTO 4 --}}
            <article class="rounded-2xl bg-[#181918] border border-white/[0.06] overflow-hidden flex flex-col justify-between">
                <div>
                    {{-- Espacio para imagen del producto 4 --}}
                    <div class="relative aspect-[4/5] w-full bg-white overflow-hidden">
                        <img
                            src="{{ asset('images/pulsera-en-uso.png') }}"
                            alt="LifeCard Pet - Placa de identificación para mascotas"
                            class="w-full h-full object-cover object-center"
                        />

                        <button
                            type="button"
                            aria-label="Guardar producto"
                            class="absolute top-3 right-3 w-7 h-7 rounded-md bg-white/95 hover:bg-white text-[#181918] shadow-sm flex items-center justify-center transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 pb-3">
                        <h3 class="text-base font-bold text-white leading-snug line-clamp-2">
                            LifeCard Pet &ndash; Placa de identificación para mascotas
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-[#8a8985] line-clamp-2">
                            Placa resistente para collar con datos de contacto y cuidados de tu mascota.
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-2">
                    <div class="flex items-baseline gap-2 mb-4">
                        <span class="text-lg font-extrabold text-white">$399</span>
                        <span class="text-xs text-[#6e6d69] line-through">$499</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <button
                            type="button"
                            class="rounded-full bg-[#242625] hover:bg-[#2f3230] text-white text-[10px] sm:text-[11px] font-bold tracking-wider uppercase py-2.5 px-2 leading-tight text-center transition cursor-pointer"
                        >
                            Añadir al carrito
                        </button>

                        <button
                            type="button"
                            class="rounded-full bg-[#e03131] hover:bg-[#c92a2a] text-white text-[10px] sm:text-[11px] font-bold tracking-wider uppercase py-2.5 px-2 leading-tight text-center flex items-center justify-center transition cursor-pointer"
                        >
                            Comprar ahora
                        </button>
                    </div>
                </div>
            </article>

        </div>
    </div>
</section>

{{-- FOOTER / CONTACTO LIFECARD --}}
<footer id="contacto" class="w-full bg-[#0d0e0d] text-white border-t border-white/10 pt-16 pb-10 px-4 sm:px-6">
    <div class="max-w-6xl mx-auto">

        {{-- Parte superior: Marca, navegación, cuenta y contacto --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/10">

            {{-- Columna 1: Logo y resumen --}}
            <div class="space-y-4">
                <a href="{{ url('/') }}" class="inline-flex items-center">
                    <img
                        src="{{ asset('images/header-logo2.png') }}"
                        alt="LifeCard"
                        class="h-7 w-auto object-contain brightness-0 invert"
                    />
                </a>
                <p class="text-xs sm:text-sm leading-relaxed text-[#8a8985]">
                    Identificación de emergencia inteligente para tener tu información clave lista cuando más importa.
                </p>
            </div>

            {{-- Columna 2: Navegación de la página --}}
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#e03131] mb-4">
                    Navegación
                </h3>
                <ul class="space-y-2.5 text-sm text-[#9e9d99]">
                    <li><a href="#inicio" class="hover:text-white transition">Inicio</a></li>
                    <li><a href="#como-funciona" class="hover:text-white transition">Lo que ofrecemos</a></li>
                    <li><a href="#tres-pasos" class="hover:text-white transition">Cómo funciona</a></li>
                    <li><a href="#tienda" class="hover:text-white transition">Tienda</a></li>
                </ul>
            </div>

            {{-- Columna 3: Cuenta y acceso --}}
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#e03131] mb-4">
                    Tu cuenta
                </h3>
                <ul class="space-y-2.5 text-sm text-[#9e9d99]">
                    @if (Route::has('login'))
                        @auth
                            <li>
                                <a href="{{ url('/dashboard') }}" class="hover:text-white transition">
                                    Ir al Dashboard
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('login') }}" class="hover:text-white transition">
                                    Iniciar sesión
                                </a>
                            </li>
                            @if (Route::has('register'))
                                <li>
                                    <a href="{{ route('register') }}" class="hover:text-white transition">
                                        Crear cuenta
                                    </a>
                                </li>
                            @endif
                        @endauth
                    @endif
                    <li><a href="#contacto" class="hover:text-white transition">Soporte y contacto</a></li>
                </ul>
            </div>

            {{-- Columna 4: Contacto directo --}}
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#e03131] mb-4">
                    Contacto
                </h3>
                <ul class="space-y-2.5 text-sm text-[#9e9d99]">
                    <li>
                        <span class="text-xs block text-[#6e6d69]">Correo de atención</span>
                        <a href="mailto:contacto@lifecard.mx" class="text-white hover:text-[#e03131] transition">
                            contacto@lifecard.mx
                        </a>
                    </li>
                    <li>
                        <span class="text-xs block text-[#6e6d69]">Disponibilidad</span>
                        <span>Lun &ndash; Vie, 9:00 a 18:00 hrs</span>
                    </li>
                </ul>
            </div>

        </div>

        {{-- Parte inferior: Derechos y avisos --}}
        <div class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#6e6d69]">
            <p>
                &copy; {{ date('Y') }} LifeCard. Todos los derechos reservados.
            </p>
            <div class="flex items-center gap-6">
                <a href="#" class="hover:text-white transition">Privacidad</a>
                <a href="#" class="hover:text-white transition">Términos</a>
            </div>
        </div>

    </div>
</footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Menú hamburguesa en móvil
            const menuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');

            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', () => {
                    const isHidden = mobileMenu.classList.toggle('hidden');
                    menuBtn.setAttribute('aria-expanded', String(!isHidden));
                });

                mobileMenu.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                        menuBtn.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // Carrusel
            const track = document.getElementById('carouselTrack');
            const slides = track.children;
            const totalSlides = slides.length;
            const prevBtn = document.getElementById('prevSlide');
            const nextBtn = document.getElementById('nextSlide');
            const dots = document.querySelectorAll('.carousel-dot');
            const carouselEl = document.getElementById('heroCarousel');

            let currentIndex = 0;
            let autoPlay;
            let touchStartX = 0;
            let touchEndX = 0;

            function updateCarousel(index) {
                currentIndex = (index + totalSlides) % totalSlides;
                track.style.transform = `translateX(-${currentIndex * 100}%)`;

                dots.forEach((dot, i) => {
                    dot.classList.toggle('bg-white', i === currentIndex);
                    dot.classList.toggle('bg-white/50', i !== currentIndex);
                });
            }

            function startAutoPlay() {
                stopAutoPlay();
                autoPlay = setInterval(() => updateCarousel(currentIndex + 1), 5000);
            }

            function stopAutoPlay() {
                clearInterval(autoPlay);
            }

            prevBtn.addEventListener('click', () => {
                updateCarousel(currentIndex - 1);
                startAutoPlay();
            });

            nextBtn.addEventListener('click', () => {
                updateCarousel(currentIndex + 1);
                startAutoPlay();
            });

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    updateCarousel(Number(dot.dataset.slide));
                    startAutoPlay();
                });
            });

            // Deslizar con el dedo en móviles
            carouselEl.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
                stopAutoPlay();
            }, { passive: true });

            carouselEl.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchStartX - touchEndX;
                if (Math.abs(diff) > 40) {
                    updateCarousel(diff > 0 ? currentIndex + 1 : currentIndex - 1);
                }
                startAutoPlay();
            }, { passive: true });

            carouselEl.addEventListener('mouseenter', stopAutoPlay);
            carouselEl.addEventListener('mouseleave', startAutoPlay);

            startAutoPlay();
        });
    </script>

</body>
</html>
