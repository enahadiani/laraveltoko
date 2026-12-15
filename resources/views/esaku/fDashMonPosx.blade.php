{{-- Dashboard monitoring penjualan dan stok. Gaya dibatasi pada #saku-pos-dash. --}}
<div id="saku-pos-dash" class="is-loading">
<style>
body,main{
  margin-top:0px !important;
}
main{
  margin-right:0px !important;
}
#saku-pos-dash,#saku-pos-dash *{box-sizing:border-box !important}
#saku-pos-dash{font-family:Inter,-apple-system,BlinkMacSystemFont,sans-serif !important;background:#f1f5f9 !important;color:#0f172a !important;line-height:1.5 !important;width:calc(100% + var(--saku-side-pull, 0px)) !important;max-width:none !important;margin-left:calc(var(--saku-side-pull, 0px) * -1) !important;position:relative !important}
#saku-pos-dash h1,#saku-pos-dash h2,#saku-pos-dash h3,#saku-pos-dash h4,#saku-pos-dash h5,#saku-pos-dash h6,#saku-pos-dash p,#saku-pos-dash label,#saku-pos-dash span,#saku-pos-dash a,#saku-pos-dash li,#saku-pos-dash button,#saku-pos-dash input,#saku-pos-dash select,#saku-pos-dash textarea,#saku-pos-dash td,#saku-pos-dash th{font-family:Inter,-apple-system,BlinkMacSystemFont,sans-serif !important;letter-spacing:normal}
#saku-pos-dash h1{font-size:1.125rem !important;line-height:1.4 !important;margin:0 !important;color:#fff !important;font-weight:700 !important}
#saku-pos-dash h2{font-size:1rem !important;line-height:1.4 !important;margin:0 !important;font-weight:700 !important}
#saku-pos-dash h3{font-size:.95rem !important;line-height:1.35 !important;margin:0 !important;font-weight:700 !important}
#saku-pos-dash h4{font-size:.75rem !important;line-height:1.35 !important;margin:0 !important;font-weight:700 !important}
#saku-pos-dash p,#saku-pos-dash label{margin:0 !important}
#saku-pos-dash button{background:transparent;border:0;padding:0;line-height:inherit;color:inherit;box-shadow:none;border-radius:0}
#saku-pos-dash input,#saku-pos-dash select,#saku-pos-dash textarea{height:auto !important;line-height:1.4 !important;box-shadow:none !important;margin:0 !important}
#saku-pos-dash table{width:100% !important;margin:0 !important;border-collapse:collapse !important;background:transparent !important}
#saku-pos-dash th,#saku-pos-dash td{border:0 !important;background:transparent !important;vertical-align:middle !important}
#saku-pos-dash svg{display:inline-block !important;vertical-align:middle !important;overflow:visible !important}
#saku-pos-dash img{max-width:none}
#saku-pos-dash .chart-box{position:relative !important;height:280px !important;width:100% !important}
#saku-pos-dash .modal-chart-box{position:relative !important;height:360px !important;width:100% !important}
#saku-pos-dash > header{position:sticky !important;top:0 !important;z-index:20 !important}
#saku-pos-dash #expandModal,#saku-pos-dash #drillModal,#saku-pos-dash #qrisModal{z-index:5000 !important}
#saku-pos-dash #toastBox{z-index:5100 !important}#saku-pos-dash .bg-slate-900{background-color:#0f172a !important}#saku-pos-dash .text-white{color:#ffffff !important}#saku-pos-dash .sticky{position:sticky !important}#saku-pos-dash .top-0{top:0rem !important}#saku-pos-dash .z-30{z-index:30 !important}#saku-pos-dash .shadow-md{box-shadow:0 4px 6px -1px rgba(15,23,42,.1),0 2px 4px -2px rgba(15,23,42,.1) !important}#saku-pos-dash .border-slate-800{border-color:#1e293b !important}#saku-pos-dash .max-w-\[1600px\]{max-width:1600px !important}#saku-pos-dash .mx-auto{margin-left:auto !important;margin-right:auto !important}#saku-pos-dash .px-4{padding-left:1rem !important;padding-right:1rem !important}#saku-pos-dash .py-3{padding-top:0.75rem !important;padding-bottom:0.75rem !important}#saku-pos-dash .flex{display:flex !important}#saku-pos-dash .flex-col{flex-direction:column !important}#saku-pos-dash .gap-3{gap:0.75rem !important}#saku-pos-dash .justify-between{justify-content:space-between !important}#saku-pos-dash .items-center{align-items:center !important}#saku-pos-dash .w-10{width:2.5rem !important}#saku-pos-dash .h-10{height:2.5rem !important}#saku-pos-dash .rounded-xl{border-radius:0.75rem !important}#saku-pos-dash .bg-gradient-to-br{background-image:linear-gradient(to bottom right,var(--saku-from),var(--saku-to)) !important}#saku-pos-dash .from-blue-500{--saku-from:#3b82f6 !important}#saku-pos-dash .to-indigo-600{--saku-to:#4f46e5 !important}#saku-pos-dash .justify-center{justify-content:center !important}#saku-pos-dash .font-extrabold{font-weight:800 !important}#saku-pos-dash .text-lg{font-size:1.125rem !important;line-height:1.75rem !important}#saku-pos-dash .tracking-tight{letter-spacing:-0.025em !important}#saku-pos-dash .shadow-inner{box-shadow:inset 0 2px 4px rgba(15,23,42,.25) !important}#saku-pos-dash .shrink-0{flex-shrink:0 !important}#saku-pos-dash .gap-2{gap:0.5rem !important}#saku-pos-dash .text-base{font-size:1rem !important;line-height:1.5rem !important}#saku-pos-dash .font-bold{font-weight:700 !important}#saku-pos-dash .px-2{padding-left:0.5rem !important;padding-right:0.5rem !important}#saku-pos-dash .py-0\.5{padding-top:0.125rem !important;padding-bottom:0.125rem !important}#saku-pos-dash .rounded-full{border-radius:9999px !important}#saku-pos-dash .text-\[11px\]{font-size:11px !important;line-height:1.35 !important}#saku-pos-dash .font-semibold{font-weight:600 !important}#saku-pos-dash .bg-emerald-500\/20{background-color:rgba(16,185,129,0.2) !important}#saku-pos-dash .text-emerald-300{color:#6ee7b7 !important}#saku-pos-dash .border{border-width:1px !important;border-style:solid !important}#saku-pos-dash .border-emerald-400\/30{border-color:rgba(52,211,153,0.3) !important}#saku-pos-dash .text-slate-400{color:#94a3b8 !important}#saku-pos-dash .inline-flex{display:inline-flex !important}#saku-pos-dash .p-1{padding:0.25rem !important}#saku-pos-dash .bg-slate-800\/95{background-color:rgba(30,41,59,0.95) !important}#saku-pos-dash .border-slate-700{border-color:#334155 !important}#saku-pos-dash .px-3\.5{padding-left:0.875rem !important;padding-right:0.875rem !important}#saku-pos-dash .py-2{padding-top:0.5rem !important;padding-bottom:0.5rem !important}#saku-pos-dash .rounded-lg{border-radius:0.5rem !important}#saku-pos-dash .text-xs{font-size:0.75rem !important;line-height:1rem !important}#saku-pos-dash .transition-all{transition:background-color .15s ease,color .15s ease,border-color .15s ease,box-shadow .15s ease,transform .15s ease !important}#saku-pos-dash .bg-blue-600{background-color:#2563eb !important}#saku-pos-dash .shadow-sm{box-shadow:0 1px 2px rgba(15,23,42,.06) !important}#saku-pos-dash .cursor-pointer{cursor:pointer !important}#saku-pos-dash .w-4{width:1rem !important}#saku-pos-dash .h-4{height:1rem !important}#saku-pos-dash .text-slate-300{color:#cbd5e1 !important}#saku-pos-dash .hover\:text-white:hover{color:#ffffff !important}#saku-pos-dash .flex-wrap{flex-wrap:wrap !important}#saku-pos-dash .gap-2\.5{gap:0.625rem !important}#saku-pos-dash .uppercase{text-transform:uppercase !important}#saku-pos-dash .tracking-wider{letter-spacing:0.05em !important}#saku-pos-dash .bg-slate-800{background-color:#1e293b !important}#saku-pos-dash .gap-1\.5{gap:0.375rem !important}#saku-pos-dash .px-3{padding-left:0.75rem !important;padding-right:0.75rem !important}#saku-pos-dash .py-1\.5{padding-top:0.375rem !important;padding-bottom:0.375rem !important}#saku-pos-dash .bg-amber-500{background-color:#f59e0b !important}#saku-pos-dash .text-slate-950{color:#020617 !important}#saku-pos-dash .w-3\.5{width:0.875rem !important}#saku-pos-dash .h-3\.5{height:0.875rem !important}#saku-pos-dash .hover\:bg-slate-700:hover{background-color:#334155 !important}#saku-pos-dash .text-slate-200{color:#e2e8f0 !important}#saku-pos-dash .transition-colors{transition:background-color .15s ease,color .15s ease,border-color .15s ease,box-shadow .15s ease,transform .15s ease !important}#saku-pos-dash .flex-1{flex:1 1 0% !important}#saku-pos-dash .w-full{width:100% !important}#saku-pos-dash .py-5{padding-top:1.25rem !important;padding-bottom:1.25rem !important}#saku-pos-dash .space-y-5 > :not([hidden]) ~ :not([hidden]){margin-top:1.25rem !important}#saku-pos-dash .rounded-2xl{border-radius:1rem !important}#saku-pos-dash .p-4{padding:1rem !important}#saku-pos-dash .bg-amber-50\/90{background-color:rgba(255,251,235,0.9) !important}#saku-pos-dash .border-amber-200{border-color:#fde68a !important}#saku-pos-dash .items-start{align-items:flex-start !important}#saku-pos-dash .shadow-xs{box-shadow:0 1px 2px rgba(15,23,42,.06) !important}#saku-pos-dash .w-5{width:1.25rem !important}#saku-pos-dash .h-5{height:1.25rem !important}#saku-pos-dash .px-2\.5{padding-left:0.625rem !important;padding-right:0.625rem !important}#saku-pos-dash .rounded-md{border-radius:0.375rem !important}#saku-pos-dash .font-medium{font-weight:500 !important}#saku-pos-dash .text-slate-800{color:#1e293b !important}#saku-pos-dash .mt-1{margin-top:0.25rem !important}#saku-pos-dash .text-slate-600{color:#475569 !important}#saku-pos-dash .bg-white\/85{background-color:rgba(255,255,255,0.85) !important}#saku-pos-dash .border-slate-200\/80{border-color:rgba(226,232,240,0.8) !important}#saku-pos-dash .text-blue-700{color:#1d4ed8 !important}#saku-pos-dash .bg-white{background-color:#ffffff !important}#saku-pos-dash .border-slate-200\/90{border-color:rgba(226,232,240,0.9) !important}#saku-pos-dash .pb-3{padding-bottom:0.75rem !important}#saku-pos-dash .mb-3{margin-bottom:0.75rem !important}#saku-pos-dash .border-slate-100{border-color:#f1f5f9 !important}#saku-pos-dash .p-1\.5{padding:0.375rem !important}#saku-pos-dash .bg-blue-50{background-color:#eff6ff !important}#saku-pos-dash .text-blue-600{color:#2563eb !important}#saku-pos-dash .text-sm{font-size:0.875rem !important;line-height:1.25rem !important}#saku-pos-dash .text-slate-500{color:#64748b !important}#saku-pos-dash .grid{display:grid !important}#saku-pos-dash .grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr)) !important}#saku-pos-dash .block{display:block !important}#saku-pos-dash .mb-1{margin-bottom:0.25rem !important}#saku-pos-dash .border-slate-300{border-color:#cbd5e1 !important}#saku-pos-dash .bg-slate-50\/70{background-color:rgba(248,250,252,0.7) !important}#saku-pos-dash .focus\:border-blue-500:focus{border-color:#3b82f6 !important}#saku-pos-dash .focus\:bg-white:focus{background-color:#ffffff !important}#saku-pos-dash .focus\:outline-none:focus{outline:none !important}#saku-pos-dash .gap-4{gap:1rem !important}#saku-pos-dash .gap-5{gap:1.25rem !important}#saku-pos-dash .p-5{padding:1.25rem !important}#saku-pos-dash .w-2\.5{width:0.625rem !important}#saku-pos-dash .h-2\.5{height:0.625rem !important}#saku-pos-dash .mt-0\.5{margin-top:0.125rem !important}#saku-pos-dash .bg-slate-100{background-color:#f1f5f9 !important}#saku-pos-dash .hover\:bg-blue-50:hover{background-color:#eff6ff !important}#saku-pos-dash .text-slate-700{color:#334155 !important}#saku-pos-dash .hover\:text-blue-700:hover{color:#1d4ed8 !important}#saku-pos-dash .border-slate-200{border-color:#e2e8f0 !important}#saku-pos-dash .bg-emerald-500{background-color:#10b981 !important}#saku-pos-dash .overflow-hidden{overflow:hidden !important}#saku-pos-dash .text-\[10px\]{font-size:10px !important;line-height:1.35 !important}#saku-pos-dash .border-blue-200\/70{border-color:rgba(191,219,254,0.7) !important}#saku-pos-dash .relative{position:relative !important}#saku-pos-dash .pl-8{padding-left:2rem !important}#saku-pos-dash .pr-3{padding-right:0.75rem !important}#saku-pos-dash .absolute{position:absolute !important}#saku-pos-dash .left-2\.5{left:0.625rem !important}#saku-pos-dash .top-2{top:0.5rem !important}#saku-pos-dash .overflow-x-auto{overflow-x:auto !important}#saku-pos-dash .text-left{text-align:left !important}#saku-pos-dash .bg-slate-50{background-color:#f8fafc !important}#saku-pos-dash .divide-slate-100 > :not([hidden]) ~ :not([hidden]){border-top-color:#f1f5f9 !important}#saku-pos-dash .py-2\.5{padding-top:0.625rem !important;padding-bottom:0.625rem !important}#saku-pos-dash .py-1{padding-top:0.25rem !important;padding-bottom:0.25rem !important}#saku-pos-dash .hover\:bg-slate-100:hover{background-color:#f1f5f9 !important}#saku-pos-dash .disabled\:opacity-40:disabled{opacity:0.4 !important}#saku-pos-dash .disabled\:pointer-events-none:disabled{pointer-events:none !important}#saku-pos-dash .fixed{position:fixed !important}#saku-pos-dash .inset-0{top:0 !important;right:0 !important;bottom:0 !important;left:0 !important}#saku-pos-dash .z-50{z-index:50 !important}#saku-pos-dash .bg-slate-900\/75{background-color:rgba(15,23,42,0.75) !important}#saku-pos-dash .backdrop-blur-xs{backdrop-filter:blur(4px) !important;-webkit-backdrop-filter:blur(4px) !important}#saku-pos-dash .p-3{padding:0.75rem !important}#saku-pos-dash .max-w-6xl{max-width:72rem !important}#saku-pos-dash .max-h-\[92vh\]{max-height:92vh !important}#saku-pos-dash .shadow-2xl{box-shadow:0 25px 50px -12px rgba(15,23,42,.35) !important}#saku-pos-dash .px-5{padding-left:1.25rem !important;padding-right:1.25rem !important}#saku-pos-dash .py-4{padding-top:1rem !important;padding-bottom:1rem !important}#saku-pos-dash .text-blue-300{color:#93c5fd !important}#saku-pos-dash .self-end{align-self:flex-end !important}#saku-pos-dash .bg-emerald-600{background-color:#059669 !important}#saku-pos-dash .hover\:bg-emerald-500:hover{background-color:#10b981 !important}#saku-pos-dash .gap-1{gap:0.25rem !important}#saku-pos-dash .overflow-y-auto{overflow-y:auto !important}#saku-pos-dash .bg-slate-50\/80{background-color:rgba(248,250,252,0.8) !important}#saku-pos-dash .mb-2{margin-bottom:0.5rem !important}#saku-pos-dash .z-40{z-index:40 !important}#saku-pos-dash .max-w-5xl{max-width:64rem !important}#saku-pos-dash .max-h-\[90vh\]{max-height:90vh !important}#saku-pos-dash .bg-blue-500\/30{background-color:rgba(59,130,246,0.3) !important}#saku-pos-dash .text-blue-200{color:#bfdbfe !important}#saku-pos-dash .border-blue-400\/30{border-color:rgba(96,165,250,0.3) !important}#saku-pos-dash .w-48{width:12rem !important}#saku-pos-dash .placeholder-slate-400::placeholder{color:#94a3b8 !important}#saku-pos-dash .focus\:border-blue-400:focus{border-color:#60a5fa !important}#saku-pos-dash .space-y-4 > :not([hidden]) ~ :not([hidden]){margin-top:1rem !important}#saku-pos-dash .pt-1{padding-top:0.25rem !important}#saku-pos-dash .bg-slate-900\/80{background-color:rgba(15,23,42,0.8) !important}#saku-pos-dash .max-w-4xl{max-width:56rem !important}#saku-pos-dash .p-2\.5{padding:0.625rem !important}#saku-pos-dash .hover\:bg-slate-50:hover{background-color:#f8fafc !important}#saku-pos-dash .hover\:bg-blue-500:hover{background-color:#3b82f6 !important}#saku-pos-dash .bg-slate-950{background-color:#020617 !important}#saku-pos-dash .min-h-\[300px\]{min-height:300px !important}#saku-pos-dash .max-h-\[400px\]{max-height:400px !important}#saku-pos-dash .overflow-auto{overflow:auto !important}#saku-pos-dash .transition-transform{transition:transform .15s ease !important}#saku-pos-dash .duration-150{transition-duration:.15s !important}#saku-pos-dash .origin-center{transform-origin:center !important}#saku-pos-dash .w-64{width:16rem !important}#saku-pos-dash .h-80{height:20rem !important}#saku-pos-dash .shadow-lg{box-shadow:0 10px 15px -3px rgba(15,23,42,.12) !important}#saku-pos-dash .max-w-none{max-width:none !important}#saku-pos-dash .space-y-2\.5 > :not([hidden]) ~ :not([hidden]){margin-top:0.625rem !important}#saku-pos-dash .font-mono{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace !important}#saku-pos-dash .text-right{text-align:right !important}#saku-pos-dash .text-teal-700{color:#0f766e !important}#saku-pos-dash .pt-2{padding-top:0.5rem !important}#saku-pos-dash .text-slate-900{color:#0f172a !important}#saku-pos-dash .space-y-3 > :not([hidden]) ~ :not([hidden]){margin-top:0.75rem !important}#saku-pos-dash .bottom-5{bottom:1.25rem !important}#saku-pos-dash .right-5{right:1.25rem !important}#saku-pos-dash .w-2{width:0.5rem !important}#saku-pos-dash .h-2{height:0.5rem !important}#saku-pos-dash .bg-emerald-400{background-color:#34d399 !important}#saku-pos-dash .tracking-wide{letter-spacing:0.025em !important}#saku-pos-dash .text-xl{font-size:1.25rem !important;line-height:1.75rem !important}#saku-pos-dash .mt-4{margin-top:1rem !important}#saku-pos-dash .pt-3{padding-top:0.75rem !important}#saku-pos-dash .truncate{overflow:hidden !important;text-overflow:ellipsis !important;white-space:nowrap !important}#saku-pos-dash .bg-amber-50{background-color:#fffbeb !important}#saku-pos-dash .text-amber-800{color:#92400e !important}#saku-pos-dash .border-amber-200\/70{border-color:rgba(253,230,138,0.7) !important}#saku-pos-dash .hover\:opacity-85:hover{opacity:0.85 !important}#saku-pos-dash .text-rose-600{color:#e11d48 !important}#saku-pos-dash .bg-emerald-50{background-color:#ecfdf5 !important}#saku-pos-dash .text-emerald-700{color:#047857 !important}#saku-pos-dash .bg-rose-50{background-color:#fff1f2 !important}#saku-pos-dash .text-rose-700{color:#be123c !important}#saku-pos-dash .bg-amber-100{background-color:#fef3c7 !important}#saku-pos-dash .bg-teal-600{background-color:#0d9488 !important}#saku-pos-dash .text-emerald-600{color:#059669 !important}#saku-pos-dash .bg-indigo-50{background-color:#eef2ff !important}#saku-pos-dash .text-indigo-700{color:#4338ca !important}#saku-pos-dash .bg-rose-100{background-color:#ffe4e6 !important}#saku-pos-dash .py-8{padding-top:2rem !important;padding-bottom:2rem !important}#saku-pos-dash .text-center{text-align:center !important}#saku-pos-dash .hover\:bg-blue-50\/70:hover{background-color:rgba(239,246,255,0.7) !important}#saku-pos-dash .bg-indigo-600{background-color:#4f46e5 !important}#saku-pos-dash .bg-rose-500{background-color:#f43f5e !important}#saku-pos-dash .bg-amber-50\/80{background-color:rgba(255,251,235,0.8) !important}#saku-pos-dash .bg-indigo-50\/70{background-color:rgba(238,242,255,0.7) !important}#saku-pos-dash .border-indigo-200{border-color:#c7d2fe !important}#saku-pos-dash .text-amber-700{color:#b45309 !important}#saku-pos-dash .bg-emerald-100{background-color:#d1fae5 !important}#saku-pos-dash .text-emerald-800{color:#065f46 !important}#saku-pos-dash .bg-blue-100{background-color:#dbeafe !important}#saku-pos-dash .text-blue-800{color:#1e40af !important}#saku-pos-dash .bg-teal-100{background-color:#ccfbf1 !important}#saku-pos-dash .text-teal-800{color:#115e59 !important}#saku-pos-dash .bg-indigo-100{background-color:#e0e7ff !important}#saku-pos-dash .text-indigo-800{color:#3730a3 !important}#saku-pos-dash .border-emerald-200{border-color:#a7f3d0 !important}#saku-pos-dash .border-amber-300{border-color:#fcd34d !important}#saku-pos-dash .hidden{display:none !important}@media (min-width:640px){#saku-pos-dash .sm\:px-6{padding-left:1.5rem !important;padding-right:1.5rem !important}#saku-pos-dash .sm\:flex-row{flex-direction:row !important}#saku-pos-dash .sm\:items-center{align-items:center !important}#saku-pos-dash .sm\:text-lg{font-size:1.125rem !important;line-height:1.75rem !important}#saku-pos-dash .sm\:text-sm{font-size:0.875rem !important;line-height:1.25rem !important}#saku-pos-dash .sm\:inline{display:inline !important}#saku-pos-dash .sm\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr)) !important}#saku-pos-dash .sm\:text-base{font-size:1rem !important;line-height:1.5rem !important}#saku-pos-dash .sm\:p-5{padding:1.25rem !important}#saku-pos-dash .sm\:w-48{width:12rem !important}#saku-pos-dash .sm\:p-6{padding:1.5rem !important}#saku-pos-dash .sm\:self-center{align-self:center !important}#saku-pos-dash .sm\:grid-cols-3{grid-template-columns:repeat(3,minmax(0,1fr)) !important}#saku-pos-dash .sm\:w-56{width:14rem !important}#saku-pos-dash .sm\:text-2xl{font-size:1.5rem !important;line-height:2rem !important}}@media (min-width:1024px){#saku-pos-dash .lg\:grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr)) !important}#saku-pos-dash .lg\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr)) !important}#saku-pos-dash .lg\:grid-cols-12{grid-template-columns:repeat(12,minmax(0,1fr)) !important}#saku-pos-dash .lg\:col-span-7{grid-column:span 7 / span 7 !important}#saku-pos-dash .lg\:col-span-5{grid-column:span 5 / span 5 !important}}@media (min-width:1280px){#saku-pos-dash .xl\:flex-row{flex-direction:row !important}#saku-pos-dash .xl\:items-center{align-items:center !important}#saku-pos-dash .xl\:justify-between{justify-content:space-between !important}#saku-pos-dash .xl\:justify-end{justify-content:flex-end !important}#saku-pos-dash .xl\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr)) !important}#saku-pos-dash .xl\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr)) !important}}
#saku-pos-dash .border-b{border-bottom-width:1px !important;border-bottom-style:solid !important}
#saku-pos-dash .border-t{border-top-width:1px !important;border-top-style:solid !important}
#saku-pos-dash .border-collapse{border-collapse:collapse !important}
#saku-pos-dash .divide-y > :not([hidden]) ~ :not([hidden]){border-top-width:1px !important;border-top-style:solid !important}
#saku-pos-dash .bg-teal-500{background-color:#14b8a6 !important}
#saku-pos-dash .hover\:bg-teal-500:hover{background-color:#14b8a6 !important}
#saku-pos-dash .text-rose-800{color:#9f1239 !important}
#saku-pos-dash .border-rose-200{border-color:#fecdd3 !important}
#saku-pos-dash > header.sticky{top:60px !important;z-index:2 !important}
#saku-pos-dash main{margin:0 !important;margin-top:60px !important}
#saku-pos-dash.is-loading{min-height:480px !important}
#saku-pos-dash #sakuDashLoading{position:absolute !important;top:0 !important;right:0 !important;bottom:0 !important;left:0 !important;z-index:40 !important;display:flex !important;align-items:center !important;justify-content:center !important;background:rgba(241,245,249,.94) !important}
#saku-pos-dash #sakuDashLoading.is-hidden{display:none !important}
#saku-pos-dash .saku-dash-loading-card{display:flex !important;flex-direction:column !important;align-items:center !important;gap:12px !important;background:#fff !important;border:1px solid #e2e8f0 !important;border-radius:16px !important;padding:28px 36px !important;box-shadow:0 10px 30px rgba(15,23,42,.08) !important}
#saku-pos-dash .saku-dash-loading-card p{font-size:14px !important;font-weight:600 !important;color:#334155 !important}
#saku-pos-dash .saku-dash-spinner{width:36px !important;height:36px !important;border:3px solid #dbeafe !important;border-top-color:#2563eb !important;border-radius:50% !important;animation:sakuDashSpin .8s linear infinite !important}
@keyframes sakuDashSpin{to{transform:rotate(360deg)}}
#saku-pos-dash .hidden{display:none !important}
</style>
<script>
(function () {
  if (!document.getElementById('saku-font-inter')) {
    var font = document.createElement('link');
    font.id = 'saku-font-inter';
    font.rel = 'stylesheet';
    font.href = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap';
    document.head.appendChild(font);
  }
  if (typeof Chart === 'undefined' && !document.getElementById('saku-chartjs')) {
    var ch = document.createElement('script');
    ch.id = 'saku-chartjs';
    ch.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
    document.head.appendChild(ch);
  }
})();
</script>
<div id="sakuDashLoading">
  <div class="saku-dash-loading-card">
    <div class="saku-dash-spinner"></div>
    <p>Memuat data penjualan, kasir, dan stok...</p>
  </div>
</div>
<!-- TOP BAR: PEMISAHAN MODUL & PERSPEKTIF PENGGUNA -->
  <header class="bg-slate-900 text-white sticky top-0 z-30 shadow-md border-b border-slate-800">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 py-3 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">

      <!-- Brand & Module Tabs (Dimensi 1: Penjualan vs Stok) -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center font-extrabold text-lg tracking-tight shadow-inner shrink-0">
            S
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h1 class="text-base sm:text-lg font-bold tracking-tight text-white">SAKU POS</h1>
              <span id="badgeYearActive" class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">Data Aktif</span>
            </div>
            <p id="subtitleDate" class="text-[11px] text-slate-400">Acuan Hari Ini • Rekap Harian per Kasir</p>
          </div>
        </div>

        <!-- Tab Modul Utama -->
        <nav class="inline-flex p-1 bg-slate-800/95 rounded-xl border border-slate-700" aria-label="Modul Utama">
          <button type="button" data-module="sales" class="module-tab flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs sm:text-sm font-bold transition-all bg-blue-600 text-white shadow-sm cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span>Monitoring Penjualan & Kasir</span>
          </button>
          <button type="button" data-module="stock" aria-disabled="true" title="Monitoring stok sementara dinonaktifkan" class="module-tab flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs sm:text-sm font-bold text-slate-500 opacity-50 cursor-not-allowed">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span>Monitoring Stok & Inventori</span>
          </button>
        </nav>
      </div>

      <!-- Perspective Switcher (Dimensi 2: Operasional Kasir vs Manajemen) -->
      <div class="flex flex-wrap items-center justify-between xl:justify-end gap-2.5">
        <div class="flex items-center gap-2">
          <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 hidden sm:inline">Perspektif:</span>
          <div class="inline-flex p-1 bg-slate-800 rounded-xl border border-slate-700" role="tablist" aria-label="Perspektif Pengguna">
            <button type="button" data-role="operasional" class="role-tab flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-amber-500 text-slate-950 shadow-sm cursor-pointer">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
              </svg>
              Operasional Kasir
            </button>
            <button type="button" data-role="manajemen" class="role-tab flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-slate-300 hover:text-white cursor-pointer">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
              Manajemen
            </button>
          </div>
        </div>

        <button id="btnResetFilters" type="button" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition-colors cursor-pointer">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Reset
        </button>
      </div>
    </div>
  </header>

  <!-- MAIN WORKSPACE -->
  <main class="flex-1 max-w-[1600px] w-full mx-auto px-4 sm:px-6 py-5 space-y-5">

    <!-- BANNER KONTEKS MODUL & PERSPEKTIF -->
    <section id="contextBanner" class="rounded-2xl p-4 border flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors bg-amber-50/90 border-amber-200">
      <div class="flex items-start sm:items-center gap-3">
        <div id="contextIconBox" class="w-10 h-10 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center font-bold shrink-0 shadow-xs">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <span id="contextModuleBadge" class="px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-blue-600 text-white">
              Modul 1: Monitoring Penjualan & Kasir
            </span>
            <span id="contextRoleBadge" class="px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-amber-500 text-slate-950">
              Perspektif: Operasional Kasir
            </span>
          </div>
          <p id="contextDescription" class="text-xs sm:text-sm font-medium text-slate-800 mt-1">
            Fokus pada transaksi harian per kasir, kesesuaian kas Tunai, verifikasi bukti foto QRIS, dan kontrol retur/void.
          </p>
        </div>
      </div>
      <div class="text-xs text-slate-600 bg-white/85 px-3 py-2 rounded-xl border border-slate-200/80 shrink-0">
        Klik baris ringkasan untuk <strong class="text-blue-700">Drill-Down</strong> & cek foto QRIS.
      </div>
    </section>

    <!-- FILTER PERIODE & DIMENSI -->
    <section class="bg-white rounded-2xl shadow-sm border border-slate-200/90 p-4">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 mb-3 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <span class="p-1.5 rounded-lg bg-blue-50 text-blue-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
            </svg>
          </span>
          <h2 class="text-sm font-bold text-slate-800">Filter Periode & Dimensi Analisis</h2>
        </div>
        <div id="activeFilterSummary" class="text-xs text-slate-500 font-medium">
          Memuat data...
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <!-- Tipe Periode -->
        <div>
          <label for="filterPeriodType" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Tipe Periode</label>
          <select id="filterPeriodType" class="w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3 py-2 text-xs sm:text-sm font-medium text-slate-800 focus:border-blue-500 focus:bg-white focus:outline-none">
            <option value="today">Hari Ini (14 Des 2026)</option>
            <option value="month" selected>Bulan (Jan – Des 2026)</option>
            <option value="quarter">Triwulan (Q1 – Q4 2026)</option>
            <option value="semester">Semester (S1 – S2 2026)</option>
            <option value="year">Tahun (2026 Penuh)</option>
          </select>
        </div>

        <!-- Nilai Periode -->
        <div>
          <label id="labelPeriodValue" for="filterPeriodValue" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Pilih Bulan (2026)</label>
          <select id="filterPeriodValue" class="w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3 py-2 text-xs sm:text-sm font-medium text-slate-800 focus:border-blue-500 focus:bg-white focus:outline-none"></select>
        </div>

        <!-- Outlet / Lokasi -->
        <div>
          <label for="filterLocation" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Outlet / Lokasi</label>
          <select id="filterLocation" class="w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3 py-2 text-xs sm:text-sm font-medium text-slate-800 focus:border-blue-500 focus:bg-white focus:outline-none"></select>
        </div>

        <!-- Filter Kontekstual 1 (Penjualan: Kasir | Stok: Kategori Barang) -->
        <div>
          <label id="labelContextFilter1" for="filterContext1" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Kasir Bertugas</label>
          <select id="filterContext1" class="w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3 py-2 text-xs sm:text-sm font-medium text-slate-800 focus:border-blue-500 focus:bg-white focus:outline-none"></select>
        </div>

        <!-- Filter Kontekstual 2 (Penjualan: Tunai & QRIS | Stok: Status Stok) -->
        <div>
          <label id="labelContextFilter2" for="filterContext2" class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Metode Pembayaran</label>
          <select id="filterContext2" class="w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3 py-2 text-xs sm:text-sm font-medium text-slate-800 focus:border-blue-500 focus:bg-white focus:outline-none"></select>
        </div>
      </div>
    </section>

    <!-- 4 KARTU KPI DINAMIS -->
    <section id="kpiGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4"></section>

    <!-- 2 GRAFIK UTAMA DENGAN EXPAND & EKSPOR CSV -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
      <!-- Chart Card A -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 p-5 flex flex-col">
        <div class="flex items-start justify-between gap-3 mb-3">
          <div>
            <div class="flex items-center gap-2">
              <span id="dotChartA" class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
              <h3 id="titleChartA" class="text-sm sm:text-base font-bold text-slate-800">Judul Grafik A</h3>
            </div>
            <p id="subChartA" class="text-xs text-slate-500 mt-0.5">Deskripsi Grafik A</p>
          </div>
          <button type="button" data-expand="A" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-700 text-xs font-semibold border border-slate-200 transition-colors shrink-0 cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
            </svg>
            Expand
          </button>
        </div>
        <div class="chart-box flex-1">
          <canvas id="canvasChartA"></canvas>
        </div>
      </div>

      <!-- Chart Card B -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 p-5 flex flex-col">
        <div class="flex items-start justify-between gap-3 mb-3">
          <div>
            <div class="flex items-center gap-2">
              <span id="dotChartB" class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
              <h3 id="titleChartB" class="text-sm sm:text-base font-bold text-slate-800">Judul Grafik B</h3>
            </div>
            <p id="subChartB" class="text-xs text-slate-500 mt-0.5">Deskripsi Grafik B</p>
          </div>
          <button type="button" data-expand="B" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-700 text-xs font-semibold border border-slate-200 transition-colors shrink-0 cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
            </svg>
            Expand
          </button>
        </div>
        <div class="chart-box flex-1">
          <canvas id="canvasChartB"></canvas>
        </div>
      </div>
    </section>

    <!-- 2 TABEL RINGKASAN (SUMMARY) + DRILL-DOWN + PAGING KETAT MAKSIMAL 5 BARIS PER HALAMAN -->
    <section class="grid grid-cols-1 xl:grid-cols-2 gap-5">

      <!-- SUMMARY TABLE 1 -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden flex flex-col">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <div class="flex items-center gap-2">
              <h3 id="titleTable1" class="text-sm sm:text-base font-bold text-slate-800">Ringkasan Utama 1</h3>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/70">Klik Baris = Drill-Down</span>
            </div>
            <p id="subTable1" class="text-xs text-slate-500 mt-0.5">Keterangan ringkasan tabel 1</p>
          </div>
          <div class="relative w-full sm:w-48">
            <input id="searchTable1" type="text" placeholder="Cari ringkasan..." class="w-full pl-8 pr-3 py-1.5 rounded-xl border border-slate-300 text-xs focus:border-blue-500 focus:outline-none" />
            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
        </div>
        <div class="overflow-x-auto flex-1">
          <table class="w-full text-left border-collapse">
            <thead id="theadTable1" class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500"></thead>
            <tbody id="tbodyTable1" class="divide-y divide-slate-100 text-xs text-slate-700"></tbody>
          </table>
        </div>
        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
          <span id="pageInfoTable1" class="text-slate-500 font-medium">Menampilkan 1–5 dari 0</span>
          <div class="inline-flex items-center gap-1.5">
            <button id="prevTable1" type="button" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:pointer-events-none cursor-pointer">Prev</button>
            <span id="pageNumTable1" class="px-2 font-bold text-slate-700">1 / 1</span>
            <button id="nextTable1" type="button" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:pointer-events-none cursor-pointer">Next</button>
          </div>
        </div>
      </div>

      <!-- SUMMARY TABLE 2 -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden flex flex-col">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <div class="flex items-center gap-2">
              <h3 id="titleTable2" class="text-sm sm:text-base font-bold text-slate-800">Ringkasan Utama 2</h3>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/70">Klik Baris = Drill-Down</span>
            </div>
            <p id="subTable2" class="text-xs text-slate-500 mt-0.5">Keterangan ringkasan tabel 2</p>
          </div>
          <div class="relative w-full sm:w-48">
            <input id="searchTable2" type="text" placeholder="Cari ringkasan..." class="w-full pl-8 pr-3 py-1.5 rounded-xl border border-slate-300 text-xs focus:border-blue-500 focus:outline-none" />
            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
        </div>
        <div class="overflow-x-auto flex-1">
          <table class="w-full text-left border-collapse">
            <thead id="theadTable2" class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500"></thead>
            <tbody id="tbodyTable2" class="divide-y divide-slate-100 text-xs text-slate-700"></tbody>
          </table>
        </div>
        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
          <span id="pageInfoTable2" class="text-slate-500 font-medium">Menampilkan 1–5 dari 0</span>
          <div class="inline-flex items-center gap-1.5">
            <button id="prevTable2" type="button" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:pointer-events-none cursor-pointer">Prev</button>
            <span id="pageNumTable2" class="px-2 font-bold text-slate-700">1 / 1</span>
            <button id="nextTable2" type="button" class="px-2.5 py-1 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:pointer-events-none cursor-pointer">Next</button>
          </div>
        </div>
      </div>

    </section>

  </main>

  <!-- MODAL 1: EXPAND CHART + TABEL + EKSPOR CSV -->
  <div id="expandModal" class="fixed inset-0 z-50 hidden bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6">
    <div class="bg-white w-full max-w-6xl max-h-[92vh] rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
      <div class="px-5 py-4 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <span class="text-[11px] font-semibold uppercase tracking-wider text-blue-300">Tampilan Detail Grafik & Ekspor Data</span>
          <h2 id="expandTitle" class="text-base sm:text-lg font-bold text-white mt-0.5">Judul Grafik</h2>
          <p id="expandSubtitle" class="text-xs text-slate-300">Subjudul</p>
        </div>
        <div class="flex items-center gap-2 self-end sm:self-center">
          <button id="btnExportCsv" type="button" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold shadow-sm transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Unduh CSV
          </button>
          <button id="btnCloseExpand" type="button" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            Tutup
          </button>
        </div>
      </div>

      <div class="p-5 overflow-y-auto space-y-5 flex-1">
        <div id="expandMetricStrip" class="grid grid-cols-1 sm:grid-cols-3 gap-3"></div>
        <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-200/80">
          <div class="modal-chart-box">
            <canvas id="canvasExpandModal"></canvas>
          </div>
        </div>
        <div>
          <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Tabel Rincian Angka Grafik</h4>
          <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left border-collapse">
              <thead id="expandTableHead" class="bg-slate-100 text-[11px] font-bold uppercase text-slate-600 border-b border-slate-200"></thead>
              <tbody id="expandTableBody" class="divide-y divide-slate-100 text-xs text-slate-700"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL 2: DRILL-DOWN RINCIAN (PAGING MAKSIMAL 5 BARIS) -->
  <div id="drillModal" class="fixed inset-0 z-40 hidden bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6">
    <div class="bg-white w-full max-w-5xl max-h-[90vh] rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
      <div class="px-5 py-4 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <span id="drillBadge" class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-500/30 text-blue-200 border border-blue-400/30">
            Drill-Down Rincian Data
          </span>
          <h2 id="drillTitle" class="text-base sm:text-lg font-bold text-white mt-1">Detail Rincian</h2>
          <p id="drillSubtitle" class="text-xs text-slate-300">Menampilkan maksimal 5 baris per halaman</p>
        </div>
        <div class="flex items-center gap-2 self-end sm:self-center">
          <div class="relative w-48 sm:w-56">
            <input id="searchDrill" type="text" placeholder="Cari di rincian ini..." class="w-full pl-8 pr-3 py-1.5 rounded-xl bg-slate-800 border border-slate-700 text-xs text-white placeholder-slate-400 focus:border-blue-400 focus:outline-none" />
            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
          <button id="btnCloseDrill" type="button" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
            Tutup
          </button>
        </div>
      </div>

      <div class="p-5 overflow-y-auto flex-1 space-y-4">
        <div id="drillSummaryStrip" class="grid grid-cols-1 sm:grid-cols-3 gap-3"></div>

        <div class="overflow-x-auto rounded-xl border border-slate-200">
          <table class="w-full text-left border-collapse">
            <thead id="drillTableHead" class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500"></thead>
            <tbody id="drillTableBody" class="divide-y divide-slate-100 text-xs text-slate-700"></tbody>
          </table>
        </div>

        <div class="flex items-center justify-between pt-1 text-xs">
          <span id="drillPageInfo" class="text-slate-500 font-medium">Menampilkan 1–5 dari 0</span>
          <div class="inline-flex items-center gap-1.5">
            <button id="prevDrill" type="button" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:pointer-events-none cursor-pointer">Prev</button>
            <span id="drillPageNum" class="px-2.5 font-bold text-slate-800">1 / 1</span>
            <button id="nextDrill" type="button" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:pointer-events-none cursor-pointer">Next</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL 3: PEMERIKSAAN & UPLOAD BUKTI FOTO QRIS -->
  <div id="qrisModal" class="fixed inset-0 z-50 hidden bg-slate-900/80 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6">
    <div class="bg-white w-full max-w-4xl max-h-[92vh] rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
      <div class="px-5 py-4 bg-slate-900 text-white flex items-center justify-between gap-3">
        <div>
          <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
            Pemeriksaan Bukti Pembayaran QRIS
          </span>
          <h2 id="qrisModalTitle" class="text-base sm:text-lg font-bold text-white mt-1">Nota QRIS</h2>
          <p id="qrisModalSubtitle" class="text-xs text-slate-300">Periksa kejelasan foto struk/notifikasi QRIS atau unggah foto baru</p>
        </div>
        <button id="btnCloseQris" type="button" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 cursor-pointer">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
          Tutup
        </button>
      </div>

      <div class="p-5 overflow-y-auto grid grid-cols-1 lg:grid-cols-12 gap-5 flex-1">
        <!-- Kolom Kiri: Viewer Foto dengan Zoom & Upload -->
        <div class="lg:col-span-7 flex flex-col gap-3">
          <div class="flex flex-wrap items-center justify-between gap-2 bg-slate-100 p-2.5 rounded-xl border border-slate-200">
            <div class="inline-flex items-center gap-1.5">
              <button id="btnZoomOut" type="button" class="px-2.5 py-1 rounded-lg bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">-</button>
              <span id="qrisZoomLabel" class="px-2 text-xs font-bold text-slate-800">100%</span>
              <button id="btnZoomIn" type="button" class="px-2.5 py-1 rounded-lg bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">+</button>
              <button id="btnZoomReset" type="button" class="px-2 py-1 rounded-lg bg-white border border-slate-300 text-[11px] font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">Reset</button>
            </div>

            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold cursor-pointer shadow-xs">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
              </svg>
              <span>Upload / Ganti Foto QRIS</span>
              <input id="qrisFileInput" type="file" accept="image/*" class="hidden" />
            </label>
          </div>

          <div class="relative bg-slate-950 rounded-2xl border border-slate-800 min-h-[300px] max-h-[400px] overflow-auto flex items-center justify-center p-4">
            <div id="qrisZoomContainer" class="transition-transform duration-150 origin-center">
              <svg id="qrisDefaultSvg" class="w-64 h-80 rounded-xl shadow-lg" viewBox="0 0 260 340" xmlns="http://www.w3.org/2000/svg">
                <rect width="260" height="340" rx="14" fill="#ffffff" />
                <rect x="0" y="0" width="260" height="52" rx="14" fill="#0f172a" />
                <rect x="0" y="34" width="260" height="18" fill="#0f172a" />
                <text x="130" y="24" text-anchor="middle" fill="#ffffff" font-family="Inter, sans-serif" font-size="13" font-weight="700">BUKTI PEMBAYARAN QRIS</text>
                <text x="130" y="42" text-anchor="middle" fill="#94a3b8" font-family="Inter, sans-serif" font-size="10">SAKU POS • STRUK / NOTIFIKASI</text>
                <rect x="75" y="68" width="110" height="110" rx="8" fill="#f8fafc" stroke="#cbd5e1" stroke-width="1.5" />
                <rect x="87" y="80" width="26" height="26" fill="#0f172a" />
                <rect x="93" y="86" width="14" height="14" fill="#ffffff" />
                <rect x="97" y="90" width="6" height="6" fill="#0f172a" />
                <rect x="147" y="80" width="26" height="26" fill="#0f172a" />
                <rect x="153" y="86" width="14" height="14" fill="#ffffff" />
                <rect x="157" y="90" width="6" height="6" fill="#0f172a" />
                <rect x="87" y="140" width="26" height="26" fill="#0f172a" />
                <rect x="93" y="146" width="14" height="14" fill="#ffffff" />
                <rect x="97" y="150" width="6" height="6" fill="#0f172a" />
                <rect x="122" y="114" width="16" height="16" fill="#0f172a" />
                <rect x="146" y="122" width="24" height="10" fill="#0f172a" />
                <rect x="124" y="140" width="12" height="24" fill="#0f172a" />
                <rect x="144" y="144" width="26" height="20" fill="#0f172a" />
                <line x1="22" y1="196" x2="238" y2="196" stroke="#e2e8f0" stroke-dasharray="4 3" />
                <text id="qrisSvgNota" x="22" y="216" fill="#334155" font-family="Inter, sans-serif" font-size="10" font-weight="600">Nota: -</text>
                <text id="qrisSvgMeta" x="22" y="233" fill="#64748b" font-family="Inter, sans-serif" font-size="10">Kasir: -</text>
                <text id="qrisSvgRef" x="22" y="250" fill="#0f766e" font-family="Inter, sans-serif" font-size="10" font-weight="700">RRN: -</text>
                <rect x="22" y="266" width="216" height="48" rx="8" fill="#f1f5f9" />
                <text x="130" y="283" text-anchor="middle" fill="#64748b" font-family="Inter, sans-serif" font-size="9" font-weight="600">NOMINAL TRANSAKSI QRIS</text>
                <text id="qrisSvgAmount" x="130" y="303" text-anchor="middle" fill="#0f172a" font-family="Inter, sans-serif" font-size="14" font-weight="800">Rp 0</text>
              </svg>
              <img id="qrisUploadedImg" src="" alt="Bukti Foto QRIS" class="hidden max-w-none rounded-xl shadow-lg" />
            </div>
          </div>
          <p id="qrisPhotoMeta" class="text-[11px] text-slate-500">Sumber foto: Bukti Foto Kasir Tersimpan</p>
        </div>

        <!-- Kolom Kanan: Detail Transaksi & Status Verifikasi -->
        <div class="lg:col-span-5 flex flex-col justify-between space-y-4">
          <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 space-y-2.5 text-xs">
            <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Informasi Transaksi QRIS</h4>
            <div class="flex justify-between gap-2">
              <span class="text-slate-500">No. Nota</span>
              <span id="qrisInfoNota" class="font-mono font-bold text-blue-700">-</span>
            </div>
            <div class="flex justify-between gap-2">
              <span class="text-slate-500">Tanggal & Outlet</span>
              <span id="qrisInfoOutlet" class="font-semibold text-slate-800 text-right">-</span>
            </div>
            <div class="flex justify-between gap-2">
              <span class="text-slate-500">Kasir Bertugas</span>
              <span id="qrisInfoCashier" class="font-semibold text-slate-800">-</span>
            </div>
            <div class="flex justify-between gap-2">
              <span class="text-slate-500">Barang</span>
              <span id="qrisInfoItem" class="font-medium text-slate-700 text-right">-</span>
            </div>
            <div class="flex justify-between gap-2">
              <span class="text-slate-500">Kode Referensi QRIS</span>
              <span id="qrisInfoRef" class="font-mono font-semibold text-teal-700">-</span>
            </div>
            <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
              <span class="text-slate-600 font-semibold">Nominal Bayar QRIS</span>
              <span id="qrisInfoAmount" class="text-base font-extrabold text-slate-900">Rp 0</span>
            </div>
          </div>

          <div class="space-y-3">
            <div>
              <label for="qrisVerifyStatus" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                Status Verifikasi Foto QRIS
              </label>
              <select id="qrisVerifyStatus" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs sm:text-sm font-semibold text-slate-800 focus:border-blue-500 focus:outline-none">
                <option value="Terverifikasi">Terverifikasi</option>
                <option value="Perlu Cek Foto">Perlu Cek Foto</option>
                <option value="Foto Buram / Tolak">Foto Buram / Tolak</option>
              </select>
            </div>

            <div>
              <label for="qrisVerifyNote" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                Catatan Pemeriksaan
              </label>
              <textarea id="qrisVerifyNote" rows="2" placeholder="Contoh: Nominal & tanggal struk sesuai mutasi QRIS..." class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-blue-500 focus:outline-none"></textarea>
            </div>

            <button id="btnSaveQrisCheck" type="button" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs sm:text-sm font-bold shadow-sm transition-colors cursor-pointer">
              Simpan Hasil Cek Foto QRIS
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toastBox" class="fixed bottom-5 right-5 z-50 hidden">
    <div class="bg-slate-900 text-white px-4 py-3 rounded-xl shadow-lg border border-slate-700 flex items-center gap-2.5 text-xs font-medium">
      <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
      <span id="toastMessage">Berhasil.</span>
    </div>
  </div>

  <script>
  (function () {
    /**
     * ============================================================================
     * SAKU POS — DUAL-MODULE & DUAL-PERSPECTIVE MONITORING DASHBOARD
     * ============================================================================
     * - Modul: 'sales' (Penjualan & Kasir) | 'stock' (Stok & Inventori)
     * - Perspektif: 'operasional' (Operasional Kasir) | 'manajemen' (Manajemen)
     * - Data Dummy: Sepanjang tahun 2026 (01 Jan 2026 – 14 Des 2026) per hari
     *   ter-mapping langsung ke nama kasir.
     * - Pembayaran: Hanya 'Tunai' dan 'QRIS' (dengan bukti foto QRIS).
     * - Paging ringkasan: 5 baris di halaman. Paging drill-down diambil per halaman dari server.
     */

        var REF_DATE = '';
    var REF_YEAR = '';
    var REF_MONTH = '';
    var STORE_OUTLETS = [];
    var ALL_STOCK_LOCATIONS = [];
    var CASHIERS = [];
    var PAYMENTS = ['Tunai', 'QRIS'];
    var CATEGORIES = [];
    var ALL_MONTHS = [];
    var MONTH_SHORT = {};
    var MONTH_FULL = {};
    var QUARTER_LABELS = {};
    var SEMESTER_LABELS = {};
    var PAGE_SIZE = 5;
    var drillSearchTimer = null;
    const SALES_TX = [];
    const NOTA_TX = [];
    const DAILY_CLOSINGS = [];
    const STOCK_BALANCES = [];
    const STOCK_MOVEMENTS = [];
    const API_URL = "{{ url('esaku-dash/monitoring-pos') }}";
    const DRILL_URL = "{{ url('esaku-dash/monitoring-pos-drill') }}";
    const QRIS_URL = "{{ url('esaku-dash/monitoring-pos-qris') }}";

    function isWarehouseLoc(name) {
      const hit = STOCK_BALANCES.find((b) => b.location === name && b.isWarehouse);
      if (hit) return true;
      return /gudang/i.test(name || '');
    }

    function clearList(list) {
      list.length = 0;
    }
function formatRp(num) {
      const sign = num < 0 ? '-' : '';
      return sign + 'Rp ' + Math.round(Math.abs(num)).toLocaleString('id-ID');
    }
    function formatCompactRp(num) {
      const abs = Math.abs(num);
      const sign = num < 0 ? '-' : '';
      if (abs >= 1e9) return sign + 'Rp ' + (abs / 1e9).toFixed(2).replace('.', ',') + ' M';
      if (abs >= 1e6) return sign + 'Rp ' + (abs / 1e6).toFixed(1).replace('.', ',') + ' jt';
      if (abs >= 1e3) return sign + 'Rp ' + (abs / 1e3).toFixed(0) + ' rb';
      return formatRp(num);
    }
    function txCount(list) {
      return list.reduce(function (s, t) { return s + (t.n != null ? Number(t.n) : 1); }, 0);
    }
    function skuCount(list) {
      return list.reduce(function (s, b) { return s + (b.skuCount != null ? Number(b.skuCount) : 1); }, 0);
    }
    function docCount(list) {
      return list.reduce(function (s, m) { return s + (m.n != null ? Number(m.n) : 1); }, 0);
    }
    function transitSkuCount(list) {
      return list.reduce(function (s, b) { return s + (b.transitSku != null ? Number(b.transitSku) : (Number(b.inTransit) > 0 ? 1 : 0)); }, 0);
    }

    function getQuarter(mNum) { return mNum <= 3 ? 'Q1' : mNum <= 6 ? 'Q2' : mNum <= 9 ? 'Q3' : 'Q4'; }
    function getSemester(mNum) { return mNum <= 6 ? 'S1' : 'S2'; }

    /**
     * ============================================================================
     * 2. STATE APLIKASI & GRAFIK
     * ============================================================================
     */
    const state = {
      module: 'sales',
      role: 'operasional',
      periodType: 'month',
      periodValue: '',
      location: 'all',
      context1: 'all',
      context2: 'all',
      table1: { page: 1, search: '', headers: [], rows: [] },
      table2: { page: 1, search: '', headers: [], rows: [] },
      drill: { page: 1, search: '', title: '', subtitle: '', badge: '', summaryCards: [], columns: [], allItems: [], pageRows: [], total: 0, load: null, mapRow: null, failed: false },
      expandPayloads: { A: null, B: null },
      expandActive: null,
      qrisActiveNotaNo: null,
      qrisPendingDataUrl: null,
      qrisZoom: 1
    };

    const chartInstances = { A: null, B: null, expand: null };

    /**
     * ============================================================================
     * 3. FILTER PERIODE (HARI INI, BULAN, TRIWULAN, SEMESTER, TAHUN) & DIMENSI
     * ============================================================================
     */
    function syncPeriodDropdown() {
      const type = state.periodType;
      const sel = document.getElementById('filterPeriodValue');
      const lbl = document.getElementById('labelPeriodValue');
      var html = '';
      var def = '';
      const todayLabel = document.getElementById('subtitleDate')?.textContent?.replace('Acuan Hari Ini: ', '').split(' • ')[0] || REF_DATE;

      if (type === 'today') {
        lbl.textContent = 'Tanggal Aktif';
        html = `<option value="${REF_DATE}">Hari Ini (${todayLabel})</option>`;
        def = REF_DATE;
      } else if (type === 'month') {
        lbl.textContent = `Pilih Bulan (${REF_YEAR})`;
        html = [...ALL_MONTHS].reverse().map((m) => `<option value="${m}">${MONTH_FULL[m] || m}</option>`).join('');
        def = ALL_MONTHS.indexOf(REF_MONTH) >= 0 ? REF_MONTH : (ALL_MONTHS[ALL_MONTHS.length - 1] || '');
      } else if (type === 'quarter') {
        lbl.textContent = `Pilih Triwulan (${REF_YEAR})`;
        html = Object.entries(QUARTER_LABELS).map(([k, v]) => `<option value="${k}">${v}</option>`).join('');
        const m = Number(REF_MONTH.slice(5, 7));
        def = m <= 3 ? 'Q1' : m <= 6 ? 'Q2' : m <= 9 ? 'Q3' : 'Q4';
      } else if (type === 'semester') {
        lbl.textContent = `Pilih Semester (${REF_YEAR})`;
        html = Object.entries(SEMESTER_LABELS).map(([k, v]) => `<option value="${k}">${v}</option>`).join('');
        def = Number(REF_MONTH.slice(5, 7)) <= 6 ? 'S1' : 'S2';
      } else {
        lbl.textContent = 'Tahun Buku';
        html = `<option value="${REF_YEAR}">Tahun ${REF_YEAR} (Jan – Des)</option>`;
        def = REF_YEAR;
      }

      sel.innerHTML = html;
      state.periodValue = def;
      sel.value = def;
    }

    function syncModuleFilters() {
      const locSel = document.getElementById('filterLocation');
      const c1Lbl = document.getElementById('labelContextFilter1');
      const c1Sel = document.getElementById('filterContext1');
      const c2Lbl = document.getElementById('labelContextFilter2');
      const c2Sel = document.getElementById('filterContext2');

      if (state.module === 'sales') {
        locSel.innerHTML = `<option value="all">Semua Outlet (${STORE_OUTLETS.length} Toko)</option>` +
          STORE_OUTLETS.map((o) => `<option value="${o}">${o}</option>`).join('');

        c1Lbl.textContent = 'Kasir Bertugas';
        c1Sel.innerHTML = `<option value="all">Semua Kasir</option>` +
          CASHIERS.map((c) => `<option value="${c}">Kasir ${c}</option>`).join('');

        c2Lbl.textContent = 'Metode Pembayaran';
        c2Sel.innerHTML = `
          <option value="all">Semua (Tunai & QRIS)</option>
          <option value="Tunai">Tunai</option>
          <option value="QRIS">QRIS</option>
        `;
      } else {
        locSel.innerHTML = `<option value="all">Semua Lokasi (Gudang + ${STORE_OUTLETS.length} Toko)</option>` +
          ALL_STOCK_LOCATIONS.map((l) => `<option value="${l}">${l}</option>`).join('');

        c1Lbl.textContent = 'Kategori Barang';
        c1Sel.innerHTML = `<option value="all">Semua Kategori</option>` +
          CATEGORIES.map((cat) => `<option value="${cat}">${cat}</option>`).join('');

        c2Lbl.textContent = 'Status Ketersediaan Stok';
        c2Sel.innerHTML = `
          <option value="all">Semua Status Stok</option>
          <option value="Kritis">Kritis (Menipis & Habis)</option>
          <option value="Habis">Habis (0 Unit)</option>
          <option value="Menipis">Menipis (Di Bawah Min)</option>
          <option value="Aman">Stok Aman</option>
        `;
      }

      state.location = 'all';
      locSel.value = 'all';
      state.context1 = 'all';
      c1Sel.value = 'all';
      state.context2 = 'all';
      c2Sel.value = 'all';
    }

    function matchPeriod(item) {
      if (state.periodType === 'today') return item.date === REF_DATE;
      if (state.periodType === 'month') return item.month === state.periodValue;
      if (state.periodType === 'quarter') return item.quarter === state.periodValue;
      if (state.periodType === 'semester') return item.semester === state.periodValue;
      return true;
    }

    /**
     * ============================================================================
     * 4. DATA SELECTORS TERFILTER
     * ============================================================================
     */
    function getFilteredSales() {
      return SALES_TX.filter((t) => {
        if (!matchPeriod(t)) return false;
        if (state.location !== 'all' && t.outlet !== state.location) return false;
        if (state.context1 !== 'all' && t.cashier !== state.context1) return false;
        if (state.context2 !== 'all' && t.payment !== state.context2) return false;
        return true;
      });
    }

    function getFilteredNotas() {
      return NOTA_TX.filter((t) => {
        if (!matchPeriod(t)) return false;
        if (state.location !== 'all' && t.outlet !== state.location) return false;
        if (state.context1 !== 'all' && t.cashier !== state.context1) return false;
        if (state.context2 !== 'all' && t.payment !== state.context2) return false;
        return true;
      });
    }

    function getFilteredClosings() {
      return DAILY_CLOSINGS.filter((c) => {
        if (!matchPeriod(c)) return false;
        if (state.location !== 'all' && c.outlet !== state.location) return false;
        if (state.context1 !== 'all' && c.cashier !== state.context1) return false;
        return true;
      });
    }

    function getFilteredStockBalances() {
      return STOCK_BALANCES.filter((b) => {
        if (state.location !== 'all' && b.location !== state.location) return false;
        if (state.context1 !== 'all' && b.category !== state.context1) return false;
        if (state.context2 !== 'all') {
          if (state.context2 === 'Kritis' && b.stockStatus === 'Aman') return false;
          if (state.context2 === 'Habis' && b.stockStatus !== 'Habis') return false;
          if (state.context2 === 'Menipis' && b.stockStatus !== 'Menipis') return false;
          if (state.context2 === 'Aman' && b.stockStatus !== 'Aman') return false;
        }
        return true;
      });
    }

    function getFilteredStockMovements() {
      return STOCK_MOVEMENTS.filter((m) => {
        if (!matchPeriod(m)) return false;
        if (state.location !== 'all' && m.location !== state.location) return false;
        if (state.context1 !== 'all' && m.category !== state.context1) return false;
        return true;
      });
    }

    /**
     * ============================================================================
     * 5. BANNER KONTEKS & 4 KARTU KPI (TERMASUK RINGKASAN FOTO QRIS)
     * ============================================================================
     */
    function renderContextBanner() {
      const banner = document.getElementById('contextBanner');
      const iconBox = document.getElementById('contextIconBox');
      const modBadge = document.getElementById('contextModuleBadge');
      const roleBadge = document.getElementById('contextRoleBadge');
      const desc = document.getElementById('contextDescription');

      const isSales = state.module === 'sales';
      const isOps = state.role === 'operasional';

      modBadge.textContent = isSales ? 'Modul 1: Monitoring Penjualan & Kasir' : 'Modul 2: Monitoring Stok & Inventori';
      modBadge.className = isSales
        ? 'px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-blue-600 text-white'
        : 'px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-teal-600 text-white';

      roleBadge.textContent = isOps ? 'Perspektif: Operasional Kasir' : 'Perspektif: Manajemen';
      roleBadge.className = isOps
        ? 'px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-amber-500 text-slate-950'
        : 'px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-indigo-600 text-white';

      banner.className = isOps
        ? 'rounded-2xl p-4 border flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors bg-amber-50/80 border-amber-200'
        : 'rounded-2xl p-4 border flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-colors bg-indigo-50/70 border-indigo-200';

      iconBox.className = isOps
        ? 'w-10 h-10 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center font-bold shrink-0 shadow-xs'
        : 'w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold shrink-0 shadow-xs';

      if (isSales && isOps) {
        desc.textContent = 'Rekap harian per kasir, penerimaan Tunai vs QRIS, pemeriksaan & unggah bukti foto QRIS, serta kontrol retur/void.';
      } else if (isSales && !isOps) {
        desc.textContent = 'Omzet bersih, HPP, laba kotor, tren antar periode, porsi Tunai vs QRIS, serta ringkasan verifikasi foto QRIS.';
      } else if (!isSales && isOps) {
        desc.textContent = 'Kesiapan stok di lokasi toko & gudang (cegah stok habis), mutasi in-transit, dan arus masuk-keluar harian.';
      } else {
        desc.textContent = 'Valuasi aset stok (Gudang Pusat vs Toko), distribusi per kategori, perputaran fast/slow-moving, dan penyesuaian stok.';
      }
    }

    function renderKPIs(salesData, notaData, closingData, stockBalances, stockMoves) {
      const kpiGrid = document.getElementById('kpiGrid');
      const validSales = salesData.filter((t) => t.status === 'Berhasil');
      const retVoidSales = salesData.filter((t) => t.status !== 'Berhasil');
      const validNotas = notaData.filter((t) => t.status === 'Berhasil');
      const retNotas = notaData.filter((t) => t.status !== 'Berhasil');
      const netSales = validSales.reduce((s, t) => s + t.total, 0);
      const totalHpp = validSales.reduce((s, t) => s + t.hpp, 0);
      const grossProfit = validSales.reduce((s, t) => s + t.margin, 0);
      const marginPct = netSales > 0 ? ((grossProfit / netSales) * 100).toFixed(1).replace('.', ',') : '0,0';

      const cashSalesTotal = validSales.filter((t) => t.payment === 'Tunai').reduce((s, t) => s + t.total, 0);
      const qrisTxAll = notaData.filter((t) => t.payment === 'QRIS');
      const qrisSalesTotal = validSales.filter((t) => t.payment === 'QRIS').reduce((s, t) => s + t.total, 0);
      const qrisVerified = txCount(qrisTxAll.filter((t) => t.qrisPhotoStatus === 'Terverifikasi'));
      const qrisNeedCheck = txCount(qrisTxAll.filter((t) => t.qrisPhotoStatus !== 'Terverifikasi'));

      var cards = [];

      if (state.module === 'sales' && state.role === 'operasional') {
        const totalVariance = closingData.reduce((s, c) => s + c.variance, 0);
        cards = [
          {
            badge: 'Pembayaran Tunai', badgeCls: 'bg-amber-100 text-amber-800',
            title: 'Penerimaan Tunai POS',
            value: formatCompactRp(cashSalesTotal),
            subLeft: `Selisih Kas: ${totalVariance === 0 ? 'Rp 0' : formatRp(totalVariance)}`,
            subRight: `${txCount(validNotas.filter((t) => t.payment === 'Tunai'))} Nota Tunai`,
            subRightCls: 'text-amber-700 font-semibold'
          },
          {
            badge: 'Bukti Foto QRIS', badgeCls: 'bg-emerald-100 text-emerald-800',
            title: 'Penerimaan QRIS & Cek Foto',
            value: formatCompactRp(qrisSalesTotal),
            valueCls: 'text-teal-700',
            subLeft: `${qrisVerified} Terverifikasi`,
            subRight: `${qrisNeedCheck} Perlu Cek / Tolak`,
            subRightCls: qrisNeedCheck > 0 ? 'text-rose-600 font-semibold' : 'text-emerald-600 font-semibold'
          },
          {
            badge: 'Produktivitas Kasir', badgeCls: 'bg-blue-100 text-blue-800',
            title: 'Total Nota & Rata-rata',
            value: `${txCount(validNotas).toLocaleString('id-ID')} Nota`,
            subLeft: `Avg: ${formatCompactRp(txCount(validNotas) > 0 ? netSales / txCount(validNotas) : 0)}/nota`,
            subRight: `${validSales.reduce((s, t) => s + t.qty, 0).toLocaleString('id-ID')} Item`,
            subRightCls: 'text-blue-700 font-semibold'
          },
          {
            badge: 'Kontrol Pengecualian', badgeCls: 'bg-rose-100 text-rose-800',
            title: 'Nota Retur & Void',
            value: `${txCount(retNotas)} Nota`,
            valueCls: 'text-rose-600',
            subLeft: `Nilai: ${formatCompactRp(retVoidSales.reduce((s, t) => s + t.total, 0))}`,
            subRight: `${txCount(notaData) > 0 ? ((txCount(retNotas) / txCount(notaData)) * 100).toFixed(1) : 0}% dari nota`,
            subRightCls: 'text-rose-600 font-semibold'
          }
        ];
      } else if (state.module === 'sales' && state.role === 'manajemen') {
        cards = [
          {
            badge: 'Top-Line Revenue', badgeCls: 'bg-blue-100 text-blue-800',
            title: 'Penjualan Bersih (Tunai + QRIS)',
            value: formatCompactRp(netSales),
            subLeft: `Tunai: ${formatCompactRp(cashSalesTotal)}`,
            subRight: `QRIS: ${formatCompactRp(qrisSalesTotal)}`,
            subRightCls: 'text-teal-700 font-semibold'
          },
          {
            badge: 'Profitabilitas', badgeCls: 'bg-emerald-100 text-emerald-800',
            title: 'Laba Kotor (Gross Profit)',
            value: formatCompactRp(grossProfit),
            valueCls: 'text-emerald-700',
            subLeft: `Margin Kotor: ${marginPct}%`,
            subRight: `HPP: ${formatCompactRp(totalHpp)}`,
            subRightCls: 'text-slate-600 font-semibold'
          },
          {
            badge: 'Audit Foto QRIS', badgeCls: 'bg-teal-100 text-teal-800',
            title: 'Status Cek Bukti Foto QRIS',
            value: `${qrisVerified} / ${txCount(qrisTxAll)} Cek`,
            valueCls: 'text-teal-700',
            subLeft: `${qrisVerified} Terverifikasi`,
            subRight: `${qrisNeedCheck} Belum / Ditolak`,
            subRightCls: qrisNeedCheck > 0 ? 'text-amber-700 font-semibold' : 'text-emerald-600 font-semibold'
          },
          {
            badge: 'Kebocoran Penjualan', badgeCls: 'bg-rose-100 text-rose-800',
            title: 'Total Nilai Retur & Void',
            value: formatCompactRp(retVoidSales.reduce((s, t) => s + t.total, 0)),
            valueCls: 'text-rose-600',
            subLeft: `${txCount(retNotas)} Nota Dibatalkan/Retur`,
            subRight: `${txCount(validNotas).toLocaleString('id-ID')} Nota Valid`,
            subRightCls: 'text-slate-600 font-medium'
          }
        ];
      } else if (state.module === 'stock' && state.role === 'operasional') {
        const habisCount = skuCount(stockBalances.filter((b) => b.stockStatus === 'Habis'));
        const menipisCount = skuCount(stockBalances.filter((b) => b.stockStatus === 'Menipis'));
        const amanCount = skuCount(stockBalances.filter((b) => b.stockStatus === 'Aman'));
        const totalInTransit = stockBalances.reduce((s, b) => s + b.inTransit, 0);
        const totalUnitOnHand = stockBalances.reduce((s, b) => s + b.qty, 0);

        cards = [
          {
            badge: 'Peringatan Rak Toko', badgeCls: 'bg-rose-100 text-rose-800',
            title: 'SKU Stok Kritis (Habis & Menipis)',
            value: `${habisCount + menipisCount} SKU`,
            valueCls: 'text-rose-600',
            subLeft: `${habisCount} Habis • ${menipisCount} Menipis`,
            subRight: 'Cek Restok Toko',
            subRightCls: 'text-rose-600 font-semibold'
          },
          {
            badge: 'Mutasi Dalam Perjalanan', badgeCls: 'bg-blue-100 text-blue-800',
            title: 'Stok In-Transit ke Toko',
            value: `${totalInTransit.toLocaleString('id-ID')} Unit`,
            valueCls: 'text-blue-700',
            subLeft: `${transitSkuCount(stockBalances)} SKU Dikirim`,
            subRight: 'Menunggu Terima',
            subRightCls: 'text-blue-600 font-semibold'
          },
          {
            badge: 'Kesiapan Jual', badgeCls: 'bg-emerald-100 text-emerald-800',
            title: 'Total Fisik Stok Tersedia',
            value: `${totalUnitOnHand.toLocaleString('id-ID')} Unit`,
            subLeft: `${amanCount} SKU Status Aman`,
            subRight: `Dari ${skuCount(stockBalances)} Posisi SKU`,
            subRightCls: 'text-emerald-600 font-semibold'
          },
          {
            badge: 'Aktivitas Gudang & Toko', badgeCls: 'bg-amber-100 text-amber-800',
            title: 'Dokumen Mutasi Periode Ini',
            value: `${docCount(stockMoves)} Dokumen`,
            subLeft: `${docCount(stockMoves.filter((m) => m.moveType === 'Penyesuaian / Retur'))} Penyesuaian/Retur`,
            subRight: 'Kartu Stok Aktif',
            subRightCls: 'text-slate-600 font-medium'
          }
        ];
      } else {
        const totalAssetValue = stockBalances.reduce((s, b) => s + b.totalValue, 0);
        const warehouseVal = stockBalances.filter((b) => isWarehouseLoc(b.location)).reduce((s, b) => s + b.totalValue, 0);
        const storeVal = totalAssetValue - warehouseVal;
        const fastCount = skuCount(stockBalances.filter((b) => b.velocity === 'Fast-Moving'));
        const slowCount = skuCount(stockBalances.filter((b) => b.velocity === 'Slow-Moving'));
        const adjMoves = stockMoves.filter((m) => m.moveType === 'Penyesuaian / Retur');
        const adjVal = adjMoves.reduce((s, m) => s + m.value, 0);

        cards = [
          {
            badge: 'Valuasi Aset Inventori', badgeCls: 'bg-indigo-100 text-indigo-800',
            title: 'Total Nilai Stok (HPP)',
            value: formatCompactRp(totalAssetValue),
            valueCls: 'text-indigo-700',
            subLeft: `Gudang: ${formatCompactRp(warehouseVal)}`,
            subRight: `Toko: ${formatCompactRp(storeVal)}`,
            subRightCls: 'text-blue-700 font-semibold'
          },
          {
            badge: 'Perputaran Barang', badgeCls: 'bg-emerald-100 text-emerald-800',
            title: 'Fast-Moving vs Slow-Moving',
            value: `${fastCount} Fast / ${slowCount} Slow`,
            subLeft: `Total ${skuCount(stockBalances)} Posisi SKU`,
            subRight: 'Optimasi Stok',
            subRightCls: 'text-emerald-600 font-semibold'
          },
          {
            badge: 'Stok Tertahan di Jalur', badgeCls: 'bg-blue-100 text-blue-800',
            title: 'Nilai Barang In-Transit',
            value: formatCompactRp(stockBalances.reduce((s, b) => s + (b.transitValue != null ? Number(b.transitValue) : b.inTransit * b.unitCost), 0)),
            subLeft: `${stockBalances.reduce((s, b) => s + b.inTransit, 0)} Unit Mutasi`,
            subRight: 'Gudang & Cabang',
            subRightCls: 'text-blue-600 font-medium'
          },
          {
            badge: 'Audit Selisih & Retur', badgeCls: 'bg-rose-100 text-rose-800',
            title: 'Nilai Penyesuaian / Retur Stok',
            value: formatCompactRp(adjVal),
            valueCls: 'text-rose-600',
            subLeft: `${docCount(adjMoves)} Kejadian`,
            subRight: 'Terpantau per Kategori',
            subRightCls: 'text-rose-600 font-semibold'
          }
        ];
      }

      kpiGrid.innerHTML = cards.map((c) => `
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/90 flex flex-col justify-between">
          <div>
            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold ${c.badgeCls} mb-2">
              ${c.badge}
            </span>
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">${c.title}</p>
            <h3 class="text-xl sm:text-2xl font-extrabold mt-1 ${c.valueCls || 'text-slate-900'}">${c.value}</h3>
          </div>
          <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs gap-2">
            <span class="font-medium text-slate-600 truncate">${c.subLeft}</span>
            <span class="${c.subRightCls} shrink-0">${c.subRight}</span>
          </div>
        </div>
      `).join('');
    }

    /**
     * ============================================================================
     * 6. RENDER 2 GRAFIK KONTEKSTUAL + EXPAND + EKSPOR CSV
     * ============================================================================
     */
    function buildTrendPoints(salesData, notaData) {
      const isDaily = state.periodType === 'month' || state.periodType === 'today';
      if (isDaily) {
        const mKey = state.periodType === 'today' ? REF_MONTH : state.periodValue;
        const yearNum = Number(String(mKey).split('-')[0]);
        const monthNum = Number(String(mKey).split('-')[1]);
        const dim = new Date(yearNum, monthNum, 0).getDate();
        const maxDay = mKey === REF_MONTH ? Math.min(dim, Number(REF_DATE.slice(8, 10)) || dim) : dim;
        const arr = [];
        for (var d = 1; d <= maxDay; d++) {
          const dStr = `${mKey}-${String(d).padStart(2, '0')}`;
          const sub = salesData.filter((t) => t.date === dStr && t.status === 'Berhasil');
          const notas = notaData.filter((t) => t.date === dStr && t.status === 'Berhasil');
          arr.push({
            label: `${String(d).padStart(2, '0')}/${mKey.split('-')[1]}`,
            sales: sub.reduce((s, t) => s + t.total, 0),
            hpp: sub.reduce((s, t) => s + t.hpp, 0),
            profit: sub.reduce((s, t) => s + t.margin, 0),
            count: txCount(notas)
          });
        }
        return { isDaily: true, points: arr };
      }

      var months = ALL_MONTHS;
      if (state.periodType === 'quarter') {
        const map = { Q1: ALL_MONTHS.slice(0, 3), Q2: ALL_MONTHS.slice(3, 6), Q3: ALL_MONTHS.slice(6, 9), Q4: ALL_MONTHS.slice(9, 12) };
        months = map[state.periodValue] || ALL_MONTHS;
      } else if (state.periodType === 'semester') {
        months = state.periodValue === 'S1' ? ALL_MONTHS.slice(0, 6) : ALL_MONTHS.slice(6, 12);
      }

      return {
        isDaily: false,
        points: months.map((m) => {
          const sub = salesData.filter((t) => t.month === m && t.status === 'Berhasil');
          const notas = notaData.filter((t) => t.month === m && t.status === 'Berhasil');
          return {
            label: `${MONTH_SHORT[m] || m} ${REF_YEAR}`,
            sales: sub.reduce((s, t) => s + t.total, 0),
            hpp: sub.reduce((s, t) => s + t.hpp, 0),
            profit: sub.reduce((s, t) => s + t.margin, 0),
            count: txCount(notas)
          };
        })
      };
    }

    function renderCharts(salesData, notaData, closingData, stockBalances, stockMoves) {
      if (chartInstances.A) chartInstances.A.destroy();
      if (chartInstances.B) chartInstances.B.destroy();

      const validSales = salesData.filter((t) => t.status === 'Berhasil');
      const validNotas = notaData.filter((t) => t.status === 'Berhasil');
      const retNotas = notaData.filter((t) => t.status !== 'Berhasil');

      if (state.module === 'sales' && state.role === 'operasional') {
        const byCashier = CASHIERS.map((c) => {
          const sub = validSales.filter((t) => t.cashier === c);
          const notaSub = validNotas.filter((t) => t.cashier === c);
          const ret = retNotas.filter((t) => t.cashier === c);
          return {
            cashier: `Kasir ${c}`,
            sales: sub.reduce((s, t) => s + t.total, 0),
            count: txCount(notaSub),
            retCount: txCount(ret)
          };
        });

        document.getElementById('titleChartA').textContent = 'Performa Transaksi & Nota per Kasir';
        document.getElementById('subChartA').textContent = 'Rekap harian yang sudah di-mapping langsung ke nama kasir bertugas';
        document.getElementById('dotChartA').className = 'w-2.5 h-2.5 rounded-full bg-amber-500';

        const cfgA = {
          type: 'bar',
          data: {
            labels: byCashier.map((d) => d.cashier),
            datasets: [
              { label: 'Total Omzet (Rp)', data: byCashier.map((d) => d.sales), backgroundColor: '#2563eb', borderRadius: 6, yAxisID: 'y' },
              { label: 'Jumlah Nota Valid', data: byCashier.map((d) => d.count), type: 'line', borderColor: '#f59e0b', backgroundColor: '#f59e0b', borderWidth: 3, pointRadius: 5, yAxisID: 'y1' }
            ]
          },
          options: {
            responsive: true, maintainAspectRatio: false,
            scales: {
              y: { beginAtZero: true, position: 'left', ticks: { callback: (v) => formatCompactRp(v), font: { size: 11 } } },
              y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { font: { size: 11 } } }
            }
          }
        };
        chartInstances.A = new Chart(document.getElementById('canvasChartA'), cfgA);

        state.expandPayloads.A = {
          title: 'Performa Transaksi & Nota per Kasir',
          subtitle: 'Evaluasi transaksi harian yang ter-mapping ke nama kasir',
          metrics: [
            { label: 'Total Nota Valid', val: `${txCount(validNotas).toLocaleString('id-ID')} Nota` },
            { label: 'Kasir Tertinggi', val: [...byCashier].sort((a, b) => b.sales - a.sales)[0]?.cashier || '-' },
            { label: 'Total Retur/Void', val: `${byCashier.reduce((s, d) => s + d.retCount, 0)} Nota` }
          ],
          chartConfig: cfgA,
          headers: ['Nama Kasir', 'Nota Valid', 'Total Omzet', 'Rata-rata / Nota', 'Nota Retur/Void'],
          rows: byCashier.map((d) => [d.cashier, d.count, formatRp(d.sales), formatRp(d.count > 0 ? d.sales / d.count : 0), d.retCount]),
          csvName: 'SAKU-Operasional-Performa-Kasir.csv'
        };

        const byPay = PAYMENTS.map((p) => {
          const sub = validSales.filter((t) => t.payment === p);
          const notaSub = validNotas.filter((t) => t.payment === p);
          return { method: p, sales: sub.reduce((s, t) => s + t.total, 0), count: txCount(notaSub) };
        });

        document.getElementById('titleChartB').textContent = 'Komposisi Pembayaran: Tunai vs QRIS';
        document.getElementById('subChartB').textContent = 'Perbandingan nilai transaksi Tunai dan QRIS (dengan bukti foto QRIS)';
        document.getElementById('dotChartB').className = 'w-2.5 h-2.5 rounded-full bg-emerald-500';

        const cfgB = {
          type: 'doughnut',
          data: {
            labels: byPay.map((d) => d.method),
            datasets: [{
              data: byPay.map((d) => d.sales),
              backgroundColor: ['#f59e0b', '#10b981'],
              borderWidth: 2, borderColor: '#ffffff'
            }]
          },
          options: {
            responsive: true, maintainAspectRatio: false, cutout: '58%',
            plugins: { legend: { position: 'bottom', labels: { font: { size: 12 } } } }
          }
        };
        chartInstances.B = new Chart(document.getElementById('canvasChartB'), cfgB);

        const totalAllPay = byPay.reduce((s, d) => s + d.sales, 0);
        state.expandPayloads.B = {
          title: 'Komposisi Pembayaran: Tunai vs QRIS',
          subtitle: 'Rincian penerimaan Tunai dan QRIS pada periode aktif',
          metrics: [
            { label: 'Penerimaan Tunai', val: formatCompactRp(byPay[0]?.sales || 0) },
            { label: 'Penerimaan QRIS', val: formatCompactRp(byPay[1]?.sales || 0) },
            { label: 'Total Penerimaan', val: formatCompactRp(totalAllPay) }
          ],
          chartConfig: cfgB,
          headers: ['Metode Pembayaran', 'Jumlah Nota', 'Total Nilai (Rp)', 'Kontribusi (%)'],
          rows: byPay.map((d) => [d.method, d.count, formatRp(d.sales), `${totalAllPay > 0 ? ((d.sales / totalAllPay) * 100).toFixed(1) : 0}%`]),
          csvName: 'SAKU-Operasional-Tunai-QRIS.csv'
        };

      } else if (state.module === 'sales' && state.role === 'manajemen') {
        const trend = buildTrendPoints(salesData, notaData);
        document.getElementById('titleChartA').textContent = trend.isDaily
          ? 'Tren Omzet, HPP & Laba Kotor (Harian)'
          : 'Tren Omzet, HPP & Laba Kotor (Bulanan)';
        document.getElementById('subChartA').textContent = 'Analisis pertumbuhan pendapatan bersih dan profitabilitas kotor';
        document.getElementById('dotChartA').className = 'w-2.5 h-2.5 rounded-full bg-indigo-600';

        const cfgA = {
          type: 'bar',
          data: {
            labels: trend.points.map((p) => p.label),
            datasets: [
              { label: 'Penjualan Bersih', data: trend.points.map((p) => p.sales), backgroundColor: '#2563eb', borderRadius: 5, order: 2 },
              { label: 'HPP', data: trend.points.map((p) => p.hpp), backgroundColor: '#94a3b8', borderRadius: 5, order: 3 },
              { label: 'Laba Kotor', data: trend.points.map((p) => p.profit), type: 'line', borderColor: '#10b981', backgroundColor: '#10b981', borderWidth: 3, tension: 0.3, order: 1 }
            ]
          },
          options: {
            responsive: true, maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { callback: (v) => formatCompactRp(v), font: { size: 11 } } } }
          }
        };
        chartInstances.A = new Chart(document.getElementById('canvasChartA'), cfgA);

        const sumSales = trend.points.reduce((s, p) => s + p.sales, 0);
        const sumProfit = trend.points.reduce((s, p) => s + p.profit, 0);
        state.expandPayloads.A = {
          title: 'Tren Penjualan Bersih, HPP & Laba Kotor',
          subtitle: 'Rincian pergerakan pendapatan dan laba kotor sesuai periode aktif',
          metrics: [
            { label: 'Total Omzet', val: formatCompactRp(sumSales) },
            { label: 'Total Laba Kotor', val: formatCompactRp(sumProfit) },
            { label: 'Rata-rata Margin', val: `${sumSales > 0 ? ((sumProfit / sumSales) * 100).toFixed(1) : 0}%` }
          ],
          chartConfig: cfgA,
          headers: ['Periode', 'Nota Valid', 'Penjualan Bersih', 'HPP', 'Laba Kotor', 'Margin (%)'],
          rows: trend.points.map((p) => [p.label, p.count, formatRp(p.sales), formatRp(p.hpp), formatRp(p.profit), `${p.sales > 0 ? ((p.profit / p.sales) * 100).toFixed(1) : 0}%`]),
          csvName: 'SAKU-Manajemen-Tren-Penjualan.csv'
        };

        const byCat = CATEGORIES.map((cat) => {
          const sub = validSales.filter((t) => t.category === cat);
          return {
            category: cat,
            sales: sub.reduce((s, t) => s + t.total, 0),
            profit: sub.reduce((s, t) => s + t.margin, 0),
            qty: sub.reduce((s, t) => s + t.qty, 0)
          };
        }).sort((a, b) => b.sales - a.sales);

        document.getElementById('titleChartB').textContent = 'Kontribusi Omzet & Laba per Kategori Barang';
        document.getElementById('subChartB').textContent = 'Identifikasi kategori penyumbang omzet dan laba kotor tertinggi';
        document.getElementById('dotChartB').className = 'w-2.5 h-2.5 rounded-full bg-emerald-500';

        const cfgB = {
          type: 'bar',
          data: {
            labels: byCat.map((c) => c.category),
            datasets: [
              { label: 'Omzet Penjualan', data: byCat.map((c) => c.sales), backgroundColor: '#4f46e5', borderRadius: 5 },
              { label: 'Laba Kotor', data: byCat.map((c) => c.profit), backgroundColor: '#10b981', borderRadius: 5 }
            ]
          },
          options: {
            indexAxis: 'y',
            responsive: true, maintainAspectRatio: false,
            scales: { x: { beginAtZero: true, ticks: { callback: (v) => formatCompactRp(v), font: { size: 10 } } }, y: { ticks: { font: { size: 10 } } } }
          }
        };
        chartInstances.B = new Chart(document.getElementById('canvasChartB'), cfgB);

        state.expandPayloads.B = {
          title: 'Kontribusi Omzet & Laba Kotor per Kategori Barang',
          subtitle: 'Perbandingan performa antar kategori produk',
          metrics: [
            { label: 'Kategori Terlaris', val: byCat[0]?.category || '-' },
            { label: 'Omzet Kategori #1', val: formatCompactRp(byCat[0]?.sales || 0) },
            { label: 'Total Unit Terjual', val: `${byCat.reduce((s, c) => s + c.qty, 0).toLocaleString('id-ID')} Unit` }
          ],
          chartConfig: cfgB,
          headers: ['Kategori Barang', 'Unit Terjual', 'Omzet Penjualan', 'Laba Kotor', 'Margin (%)'],
          rows: byCat.map((c) => [c.category, c.qty, formatRp(c.sales), formatRp(c.profit), `${c.sales > 0 ? ((c.profit / c.sales) * 100).toFixed(1) : 0}%`]),
          csvName: 'SAKU-Manajemen-Penjualan-Kategori.csv'
        };

      } else if (state.module === 'stock' && state.role === 'operasional') {
        const locsToChart = state.location === 'all' ? ALL_STOCK_LOCATIONS : [state.location];
        const statusByLoc = locsToChart.map((loc) => {
          const sub = stockBalances.filter((b) => b.location === loc);
          return {
            location: loc,
            aman: skuCount(sub.filter((b) => b.stockStatus === 'Aman')),
            menipis: skuCount(sub.filter((b) => b.stockStatus === 'Menipis')),
            habis: skuCount(sub.filter((b) => b.stockStatus === 'Habis'))
          };
        });

        document.getElementById('titleChartA').textContent = 'Sebaran Status Stok per Lokasi (Aman vs Menipis vs Habis)';
        document.getElementById('subChartA').textContent = 'Mencegah stok kosong saat transaksi POS di toko';
        document.getElementById('dotChartA').className = 'w-2.5 h-2.5 rounded-full bg-rose-500';

        const cfgA = {
          type: 'bar',
          data: {
            labels: statusByLoc.map((l) => l.location),
            datasets: [
              { label: 'Stok Aman', data: statusByLoc.map((l) => l.aman), backgroundColor: '#10b981', borderRadius: 4 },
              { label: 'Menipis (< Min)', data: statusByLoc.map((l) => l.menipis), backgroundColor: '#f59e0b', borderRadius: 4 },
              { label: 'Habis (0 Unit)', data: statusByLoc.map((l) => l.habis), backgroundColor: '#f43f5e', borderRadius: 4 }
            ]
          },
          options: {
            responsive: true, maintainAspectRatio: false,
            scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } }
          }
        };
        chartInstances.A = new Chart(document.getElementById('canvasChartA'), cfgA);

        state.expandPayloads.A = {
          title: 'Sebaran Status Ketersediaan Stok per Lokasi',
          subtitle: 'Jumlah SKU berstatus Aman, Menipis, dan Habis per lokasi',
          metrics: [
            { label: 'Total SKU Aman', val: `${statusByLoc.reduce((s, l) => s + l.aman, 0)} SKU` },
            { label: 'Total SKU Menipis', val: `${statusByLoc.reduce((s, l) => s + l.menipis, 0)} SKU` },
            { label: 'Total SKU Habis', val: `${statusByLoc.reduce((s, l) => s + l.habis, 0)} SKU` }
          ],
          chartConfig: cfgA,
          headers: ['Lokasi / Outlet', 'Stok Aman (SKU)', 'Menipis (SKU)', 'Habis (SKU)', 'Total SKU'],
          rows: statusByLoc.map((l) => [l.location, l.aman, l.menipis, l.habis, l.aman + l.menipis + l.habis]),
          csvName: 'SAKU-Operasional-Status-Stok.csv'
        };

        const moveByCat = CATEGORIES.map((cat) => {
          const sub = stockMoves.filter((m) => m.category === cat);
          const masuk = sub.filter((m) => m.qty > 0).reduce((s, m) => s + m.qty, 0);
          const keluar = sub.filter((m) => m.qty < 0).reduce((s, m) => s + Math.abs(m.qty), 0);
          return { category: cat, masuk, keluar };
        });

        document.getElementById('titleChartB').textContent = 'Volume Stok Masuk vs Keluar per Kategori';
        document.getElementById('subChartB').textContent = 'Keseimbangan pasokan mutasi/PO masuk vs penjualan & retur';
        document.getElementById('dotChartB').className = 'w-2.5 h-2.5 rounded-full bg-teal-500';

        const cfgB = {
          type: 'bar',
          data: {
            labels: moveByCat.map((c) => c.category.split(' ')[0]),
            datasets: [
              { label: 'Unit Masuk', data: moveByCat.map((c) => c.masuk), backgroundColor: '#0d9488', borderRadius: 5 },
              { label: 'Unit Keluar', data: moveByCat.map((c) => c.keluar), backgroundColor: '#64748b', borderRadius: 5 }
            ]
          },
          options: {
            responsive: true, maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
          }
        };
        chartInstances.B = new Chart(document.getElementById('canvasChartB'), cfgB);

        state.expandPayloads.B = {
          title: 'Volume Pergerakan Stok Masuk vs Keluar per Kategori',
          subtitle: 'Perbandingan unit barang masuk dan keluar pada periode aktif',
          metrics: [
            { label: 'Total Unit Masuk', val: `${moveByCat.reduce((s, c) => s + c.masuk, 0).toLocaleString('id-ID')} Unit` },
            { label: 'Total Unit Keluar', val: `${moveByCat.reduce((s, c) => s + c.keluar, 0).toLocaleString('id-ID')} Unit` },
            { label: 'Net Perubahan', val: `${(moveByCat.reduce((s, c) => s + (c.masuk - c.keluar), 0)).toLocaleString('id-ID')} Unit` }
          ],
          chartConfig: cfgB,
          headers: ['Kategori Barang', 'Unit Masuk', 'Unit Keluar', 'Net Perubahan'],
          rows: moveByCat.map((c) => [c.category, c.masuk, c.keluar, c.masuk - c.keluar]),
          csvName: 'SAKU-Operasional-Arus-Stok.csv'
        };

      } else {
        const valByCat = CATEGORIES.map((cat) => {
          const sub = stockBalances.filter((b) => b.category === cat);
          const whVal = sub.filter((b) => isWarehouseLoc(b.location)).reduce((s, b) => s + b.totalValue, 0);
          const stVal = sub.filter((b) => !isWarehouseLoc(b.location)).reduce((s, b) => s + b.totalValue, 0);
          return { category: cat, whVal, stVal, total: whVal + stVal };
        }).sort((a, b) => b.total - a.total);

        document.getElementById('titleChartA').textContent = 'Valuasi Nilai Stok per Kategori (Gudang Pusat vs Toko)';
        document.getElementById('subChartA').textContent = 'Sebaran nilai aset inventori (HPP) antara gudang dan toko';
        document.getElementById('dotChartA').className = 'w-2.5 h-2.5 rounded-full bg-indigo-600';

        const cfgA = {
          type: 'bar',
          data: {
            labels: valByCat.map((c) => c.category),
            datasets: [
              { label: 'Nilai Gudang Pusat', data: valByCat.map((c) => c.whVal), backgroundColor: '#1e293b', borderRadius: 4 },
              { label: 'Nilai Outlet Toko', data: valByCat.map((c) => c.stVal), backgroundColor: '#0d9488', borderRadius: 4 }
            ]
          },
          options: {
            indexAxis: 'y',
            responsive: true, maintainAspectRatio: false,
            scales: {
              x: { stacked: true, beginAtZero: true, ticks: { callback: (v) => formatCompactRp(v), font: { size: 10 } } },
              y: { stacked: true, ticks: { font: { size: 10 } } }
            }
          }
        };
        chartInstances.A = new Chart(document.getElementById('canvasChartA'), cfgA);

        const grandStockVal = valByCat.reduce((s, c) => s + c.total, 0);
        state.expandPayloads.A = {
          title: 'Valuasi Nilai Stok per Kategori (Gudang Pusat vs Toko)',
          subtitle: 'Distribusi nilai aset inventori berdasarkan harga pokok (HPP)',
          metrics: [
            { label: 'Total Nilai Inventori', val: formatCompactRp(grandStockVal) },
            { label: 'Kategori Nilai Terbesar', val: valByCat[0]?.category || '-' },
            { label: 'Porsi Stok Toko', val: `${grandStockVal > 0 ? ((valByCat.reduce((s, c) => s + c.stVal, 0) / grandStockVal) * 100).toFixed(1) : 0}%` }
          ],
          chartConfig: cfgA,
          headers: ['Kategori Barang', 'Nilai Gudang Pusat', 'Nilai Outlet Toko', 'Total Valuasi'],
          rows: valByCat.map((c) => [c.category, formatRp(c.whVal), formatRp(c.stVal), formatRp(c.total)]),
          csvName: 'SAKU-Manajemen-Valuasi-Stok.csv'
        };

        const velGroups = ['Fast-Moving', 'Normal', 'Slow-Moving'].map((v) => {
          const sub = stockBalances.filter((b) => b.velocity === v);
          return {
            velocity: v,
            skuCount: skuCount(sub),
            stockValue: sub.reduce((s, b) => s + b.totalValue, 0),
            soldUnits: sub.reduce((s, b) => s + b.sold30d, 0)
          };
        });

        document.getElementById('titleChartB').textContent = 'Analisis Perputaran Stok (Fast-Moving vs Slow-Moving)';
        document.getElementById('subChartB').textContent = 'Nilai stok tertahan vs volume terjual ${REF_YEAR}';
        document.getElementById('dotChartB').className = 'w-2.5 h-2.5 rounded-full bg-amber-500';

        const cfgB = {
          type: 'bar',
          data: {
            labels: velGroups.map((g) => g.velocity),
            datasets: [
              { label: 'Valuasi Stok Tertahan (Rp)', data: velGroups.map((g) => g.stockValue), backgroundColor: ['#10b981', '#3b82f6', '#f43f5e'], borderRadius: 6, yAxisID: 'y' },
              { label: 'Volume Terjual Des (Unit)', data: velGroups.map((g) => g.soldUnits), type: 'line', borderColor: '#f59e0b', backgroundColor: '#f59e0b', borderWidth: 3, pointRadius: 5, yAxisID: 'y1' }
            ]
          },
          options: {
            responsive: true, maintainAspectRatio: false,
            scales: {
              y: { beginAtZero: true, position: 'left', ticks: { callback: (v) => formatCompactRp(v), font: { size: 11 } } },
              y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { font: { size: 11 } } }
            }
          }
        };
        chartInstances.B = new Chart(document.getElementById('canvasChartB'), cfgB);

        state.expandPayloads.B = {
          title: 'Analisis Perputaran Stok (Fast-Moving vs Slow-Moving)',
          subtitle: 'Perbandingan nilai stok dan kecepatan penjualan per klasifikasi',
          metrics: [
            { label: 'SKU Fast-Moving', val: `${velGroups[0]?.skuCount || 0} Posisi SKU` },
            { label: 'SKU Slow-Moving', val: `${velGroups[2]?.skuCount || 0} Posisi SKU` },
            { label: 'Modal di Slow-Moving', val: formatCompactRp(velGroups[2]?.stockValue || 0) }
          ],
          chartConfig: cfgB,
          headers: ['Klasifikasi Perputaran', 'Jumlah Posisi SKU', 'Unit Terjual Des', 'Nilai Stok Tertahan'],
          rows: velGroups.map((g) => [g.velocity, g.skuCount, g.soldUnits, formatRp(g.stockValue)]),
          csvName: 'SAKU-Manajemen-Perputaran-Stok.csv'
        };
      }
    }

    /**
     * ============================================================================
     * 7. SUMMARY TABLES + DRILL-DOWN + PAGING MAKSIMAL 5 BARIS PER HALAMAN
     * ============================================================================
     */
    function qrisBadgeHtml(tx) {
      if (tx.payment !== 'QRIS') {
        return `<span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200/70">Tunai</span>`;
      }
      const st = tx.qrisPhotoStatus || 'Perlu Cek Foto';
      const cls = st === 'Terverifikasi'
        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
        : st === 'Foto Buram / Tolak'
        ? 'bg-rose-100 text-rose-700 border-rose-200'
        : 'bg-amber-100 text-amber-800 border-amber-300';
      return `<button type="button" data-qris-nota="${tx.notaNo}" class="btn-open-qris inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-bold border ${cls} hover:opacity-85 cursor-pointer">
        <span>QRIS • ${st}</span>
      </button>`;
    }

    function buildSummaryTablesData(salesData, notaData, closingData, stockBalances, stockMoves) {
      if (state.module === 'sales' && state.role === 'operasional') {
        // TABLE 1: Ringkasan Harian per Kasir & Outlet (Tunai & QRIS)
        const groupedDaily = {};
        closingData.forEach((c) => {
          const key = `${c.date}|${c.outlet}|${c.cashier}`;
          if (!groupedDaily[key]) {
            groupedDaily[key] = {
              id: key, date: c.date, outlet: c.outlet, cashier: c.cashier,
              expectedCash: c.expectedCash, physicalCash: c.physicalCash,
              variance: c.variance, qrisSales: c.qrisSales
            };
          }
        });

        state.table1.headers = ['Tanggal & Kasir', 'Outlet', 'Kas Tunai', 'QRIS', 'Selisih'];
        state.table1.rows = Object.values(groupedDaily).map((g) => {
          const relatedTx = notaData.filter((t) => t.date === g.date && t.outlet === g.outlet && t.cashier === g.cashier);
          const qrisNeed = txCount(relatedTx.filter((t) => t.payment === 'QRIS' && t.qrisPhotoStatus !== 'Terverifikasi'));
          return {
            searchKey: `${g.date} ${g.cashier} ${g.outlet}`,
            cells: [
              `<div class="font-bold text-slate-800">${g.date}</div><div class="text-[11px] font-semibold text-blue-700">Kasir ${g.cashier}</div>`,
              `<span class="font-medium text-slate-700">${g.outlet}</span>`,
              `<span class="font-semibold text-slate-900">${formatRp(g.physicalCash)}</span>`,
              `<div><span class="font-semibold text-teal-700">${formatRp(g.qrisSales)}</span>${qrisNeed > 0 ? `<div class="text-[10px] font-bold text-rose-600">${qrisNeed} cek foto</div>` : ''}</div>`,
              g.variance === 0
                ? `<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Sesuai</span>`
                : `<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700">${formatRp(g.variance)}</span>`
            ],
            drillPayload: {
              badge: 'Drill-Down Transaksi Harian Kasir',
              title: `Transaksi POS — Kasir ${g.cashier} (${g.date})`,
              subtitle: `${g.outlet} • Klik tombol QRIS untuk cek atau upload foto bukti QRIS`,
              summaryCards: [
                { label: 'Kas Fisik Tunai', val: formatRp(g.physicalCash) },
                { label: 'Total QRIS', val: formatRp(g.qrisSales) },
                { label: 'Selisih Tunai', val: formatRp(g.variance) }
              ],
              columns: ['No. Nota', 'Barang', 'Nominal', 'Metode & Foto QRIS', 'Status'],
              items: [],
              load: { jenis: 'kasir-harian', tanggal: g.date, outlet: g.outlet, kasir: g.cashier },
              mapRow: (t) => ({
                searchKey: `${t.notaNo} ${t.productName} ${t.payment} ${t.qrisPhotoStatus || ''} ${t.status}`,
                cols: [
                  `<span class="font-mono font-semibold text-blue-700">${t.notaNo}</span>`,
                  `${t.productName} (${t.qty}x)`,
                  `<span class="font-bold">${formatRp(t.total)}</span>`,
                  qrisBadgeHtml(t),
                  `<span class="px-2 py-0.5 rounded-full text-[11px] font-semibold ${t.status === 'Berhasil' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-100 text-rose-700'}">${t.status}</span>`
                ]
              })
            }
          };
        });

        document.getElementById('titleTable1').textContent = 'Ringkasan Harian per Kasir (Tunai, QRIS & Selisih)';
        document.getElementById('subTable1').textContent = 'Klik baris untuk drill-down nota & periksa/upload bukti foto QRIS';

        // TABLE 2: Ringkasan Pemeriksaan Bukti Foto QRIS per Kasir
        state.table2.headers = ['Kasir Bertugas', 'Nota QRIS', 'Terverifikasi', 'Perlu Cek/Tolak'];
        state.table2.rows = CASHIERS.map((c) => {
          const qrisList = notaData.filter((t) => t.cashier === c && t.payment === 'QRIS');
          const verCount = txCount(qrisList.filter((t) => t.qrisPhotoStatus === 'Terverifikasi'));
          const pendingCount = txCount(qrisList) - verCount;
          const qrisSum = salesData.filter((t) => t.cashier === c && t.payment === 'QRIS' && t.status === 'Berhasil').reduce((s, t) => s + t.total, 0);

          return {
            searchKey: `Kasir ${c}`,
            cells: [
              `<div class="font-bold text-slate-800">Kasir ${c}</div><div class="text-[11px] text-teal-700 font-medium">${formatCompactRp(qrisSum)}</div>`,
              `<span class="font-semibold">${txCount(qrisList)} Nota</span>`,
              `<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">${verCount} Foto</span>`,
              pendingCount > 0
                ? `<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">${pendingCount} Foto</span>`
                : `<span class="text-slate-400">0</span>`
            ],
            drillPayload: {
              badge: 'Drill-Down Bukti Foto QRIS',
              title: `Pemeriksaan Foto QRIS — Kasir ${c}`,
              subtitle: 'Klik status QRIS pada baris untuk melihat/zoom foto, upload foto baru, atau ubah status verifikasi',
              summaryCards: [
                { label: 'Total Nota QRIS', val: `${txCount(qrisList)} Nota` },
                { label: 'Foto Terverifikasi', val: `${verCount} Nota` },
                { label: 'Perlu Cek / Tolak', val: `${pendingCount} Nota` }
              ],
              columns: ['No. Nota', 'Tanggal', 'Outlet', 'Nominal QRIS', 'Aksi Cek Foto QRIS'],
              items: [],
              load: { jenis: 'qris-kasir', kasir: c, bayar: 'QRIS' },
              mapRow: (t) => ({
                searchKey: `${t.notaNo} ${t.date} ${t.outlet} ${t.qrisPhotoStatus}`,
                cols: [
                  `<span class="font-mono font-semibold text-blue-700">${t.notaNo}</span>`,
                  t.date,
                  t.outlet,
                  `<span class="font-bold text-slate-900">${formatRp(t.total)}</span>`,
                  `<button type="button" data-qris-nota="${t.notaNo}" class="btn-open-qris px-2.5 py-1 rounded-lg bg-teal-600 hover:bg-teal-500 text-white text-[11px] font-bold cursor-pointer">Cek Foto (${t.qrisPhotoStatus})</button>`
                ]
              })
            }
          };
        });

        document.getElementById('titleTable2').textContent = 'Ringkasan Bukti Foto QRIS per Kasir';
        document.getElementById('subTable2').textContent = 'Klik kasir untuk drill-down dan mengecek foto QRIS tiap nota';

      } else if (state.module === 'sales' && state.role === 'manajemen') {
        const okSales = salesData.filter((t) => t.status === 'Berhasil');
        state.table1.headers = ['Kategori Barang', 'Unit', 'Omzet Bersih', 'Laba Kotor', 'Margin'];
        state.table1.rows = CATEGORIES.map((cat) => {
          const sub = okSales.filter((t) => t.category === cat);
          const omzet = sub.reduce((s, t) => s + t.total, 0);
          const profit = sub.reduce((s, t) => s + t.margin, 0);
          const qty = sub.reduce((s, t) => s + t.qty, 0);
          const mPct = omzet > 0 ? ((profit / omzet) * 100).toFixed(1) : '0.0';

          return {
            searchKey: cat,
            cells: [
              `<div class="font-bold text-slate-800">${cat}</div><div class="text-[11px] text-slate-400">Klik untuk rincian SKU</div>`,
              `<span class="font-medium">${qty.toLocaleString('id-ID')}</span>`,
              `<span class="font-bold text-slate-900">${formatRp(omzet)}</span>`,
              `<span class="font-semibold text-emerald-600">${formatRp(profit)}</span>`,
              `<span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-bold bg-indigo-50 text-indigo-700">${mPct}%</span>`
            ],
            drillPayload: {
              badge: 'Drill-Down Kategori Penjualan',
              title: `Rincian Produk Terjual — ${cat}`,
              subtitle: 'Performa penjualan dan laba kotor per SKU',
              summaryCards: [
                { label: 'Total Omzet Kategori', val: formatRp(omzet) },
                { label: 'Total Laba Kotor', val: formatRp(profit) },
                { label: 'Unit Terjual', val: `${qty.toLocaleString('id-ID')} Unit` }
              ],
              columns: ['Kode SKU', 'Nama Barang', 'Unit Terjual', 'Omzet Bersih', 'Laba Kotor', 'Margin (%)'],
              items: [],
              load: { jenis: 'sku-kategori', kategori: cat },
              mapRow: (s) => ({
                searchKey: `${s.sku} ${s.productName}`,
                cols: [
                  `<span class="font-mono font-semibold text-blue-700">${s.sku}</span>`,
                  `<span class="font-semibold text-slate-800">${s.productName}</span>`,
                  Number(s.qty).toLocaleString('id-ID'),
                  `<span class="font-bold">${formatRp(s.total)}</span>`,
                  `<span class="font-semibold text-emerald-600">${formatRp(s.margin)}</span>`,
                  `${s.total > 0 ? ((s.margin / s.total) * 100).toFixed(1) : 0}%`
                ]
              })
            }
          };
        });

        document.getElementById('titleTable1').textContent = 'Ringkasan Penjualan & Margin per Kategori';
        document.getElementById('subTable1').textContent = 'Klik kategori untuk drill-down rincian per SKU';

        // TABLE 2: Ringkasan Outlet & Audit Foto QRIS
        state.table2.headers = ['Outlet / Cabang', 'Omzet Bersih', 'QRIS', 'Cek Foto QRIS'];
        state.table2.rows = STORE_OUTLETS.map((out) => {
          const allOut = salesData.filter((t) => t.outlet === out);
          const okOut = allOut.filter((t) => t.status === 'Berhasil');
          const notaOut = notaData.filter((t) => t.outlet === out && t.status === 'Berhasil');
          const omzet = okOut.reduce((s, t) => s + t.total, 0);
          const qrisOut = notaData.filter((t) => t.outlet === out && t.payment === 'QRIS');
          const qrisOmzet = okOut.filter((t) => t.payment === 'QRIS').reduce((s, t) => s + t.total, 0);
          const qrisPending = txCount(qrisOut.filter((t) => t.qrisPhotoStatus !== 'Terverifikasi'));

          return {
            searchKey: out,
            cells: [
              `<div class="font-bold text-slate-800">${out}</div><div class="text-[11px] text-slate-400">${txCount(notaOut).toLocaleString('id-ID')} Nota</div>`,
              `<span class="font-bold text-blue-700">${formatRp(omzet)}</span>`,
              `<span class="font-semibold text-teal-700">${formatCompactRp(qrisOmzet)}</span>`,
              qrisPending > 0
                ? `<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">${qrisPending} Perlu Cek</span>`
                : `<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Lengkap</span>`
            ],
            drillPayload: {
              badge: 'Drill-Down Cabang & Bukti QRIS',
              title: `Daftar Transaksi QRIS & POS — ${out}`,
              subtitle: 'Klik tombol foto QRIS untuk memeriksa bukti pembayaran cabang ini',
              summaryCards: [
                { label: 'Omzet Cabang', val: formatRp(omzet) },
                { label: 'Total QRIS', val: formatRp(qrisOmzet) },
                { label: 'Foto QRIS Perlu Cek', val: `${qrisPending} Nota` }
              ],
              columns: ['No. Nota', 'Tanggal', 'Kasir', 'Nominal', 'Metode & Foto QRIS'],
              items: [],
              load: { jenis: 'qris-outlet', outlet: out, bayar: 'QRIS' },
              mapRow: (t) => ({
                searchKey: `${t.notaNo} ${t.date} ${t.cashier} ${t.qrisPhotoStatus}`,
                cols: [
                  `<span class="font-mono font-semibold text-blue-700">${t.notaNo}</span>`,
                  t.date,
                  `Kasir ${t.cashier}`,
                  `<span class="font-bold">${formatRp(t.total)}</span>`,
                  qrisBadgeHtml(t)
                ]
              })
            }
          };
        });

        document.getElementById('titleTable2').textContent = 'Ringkasan Cabang & Status Foto QRIS';
        document.getElementById('subTable2').textContent = 'Klik cabang untuk drill-down dan memeriksa foto QRIS';

      } else if (state.module === 'stock' && state.role === 'operasional') {
        state.table1.headers = ['Kategori Barang', 'Stok Fisik', 'In-Transit', 'Status Kritis'];
        state.table1.rows = CATEGORIES.map((cat) => {
          const sub = stockBalances.filter((b) => b.category === cat);
          const totalQty = sub.reduce((s, b) => s + b.qty, 0);
          const totalTransit = sub.reduce((s, b) => s + b.inTransit, 0);
          const critCount = skuCount(sub.filter((b) => b.stockStatus !== 'Aman'));

          return {
            searchKey: cat,
            cells: [
              `<div class="font-bold text-slate-800">${cat}</div><div class="text-[11px] text-slate-400">${skuCount(sub)} Posisi SKU</div>`,
              `<span class="font-bold text-slate-900">${totalQty.toLocaleString('id-ID')} Unit</span>`,
              totalTransit > 0
                ? `<span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700">+${totalTransit} Unit</span>`
                : `<span class="text-slate-400">0</span>`,
              critCount > 0
                ? `<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700">${critCount} SKU Kritis</span>`
                : `<span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Aman</span>`
            ],
            drillPayload: {
              badge: 'Drill-Down Kartu Stok Kategori',
              title: `Rincian Stok per SKU & Lokasi — ${cat}`,
              subtitle: 'Pantauan sisa stok, batas minimum, dan pengiriman in-transit',
              summaryCards: [
                { label: 'Total Fisik Tersedia', val: `${totalQty.toLocaleString('id-ID')} Unit` },
                { label: 'Sedang In-Transit', val: `${totalTransit} Unit` },
                { label: 'SKU Kritis', val: `${critCount} SKU` }
              ],
              columns: ['SKU & Barang', 'Lokasi', 'Sisa Stok', 'Min. Stok', 'In-Transit', 'Status'],
              items: [],
              load: { jenis: 'stok-kategori', kategori: cat, urut: 'qty' },
              mapRow: (b) => ({
                searchKey: `${b.sku} ${b.productName} ${b.location} ${b.stockStatus}`,
                cols: [
                  `<div class="font-semibold text-slate-800">${b.productName}</div><div class="text-[10px] text-slate-400">${b.sku}</div>`,
                  b.location,
                  `<span class="font-bold ${b.qty === 0 ? 'text-rose-600' : b.qty <= b.minStock ? 'text-amber-600' : 'text-slate-900'}">${b.qty} Unit</span>`,
                  `${b.minStock} Unit`,
                  b.inTransit > 0 ? `<span class="text-blue-700 font-semibold">+${b.inTransit}</span>` : '—',
                  `<span class="px-2 py-0.5 rounded-full text-[11px] font-bold ${b.stockStatus === 'Habis' ? 'bg-rose-100 text-rose-700' : b.stockStatus === 'Menipis' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-700'}">${b.stockStatus}</span>`
                ]
              })
            }
          };
        });

        document.getElementById('titleTable1').textContent = 'Ringkasan Kesiapan Stok per Kategori';
        document.getElementById('subTable1').textContent = 'Klik kategori untuk drill-down rincian SKU';

        state.table2.headers = ['Lokasi / Outlet', 'Dok. Mutasi', 'Unit Masuk', 'Unit Keluar'];
        const locsToList = state.location === 'all' ? ALL_STOCK_LOCATIONS : [state.location];
        state.table2.rows = locsToList.map((loc) => {
          const sub = stockMoves.filter((m) => m.location === loc);
          const masuk = sub.filter((m) => m.qty > 0).reduce((s, m) => s + m.qty, 0);
          const keluar = sub.filter((m) => m.qty < 0).reduce((s, m) => s + Math.abs(m.qty), 0);

          return {
            searchKey: loc,
            cells: [
              `<div class="font-bold text-slate-800">${loc}</div><div class="text-[11px] text-slate-400">Titik Stok Aktif</div>`,
              `<span class="font-semibold">${docCount(sub)} Dokumen</span>`,
              `<span class="font-semibold text-teal-700">+${masuk.toLocaleString('id-ID')}</span>`,
              `<span class="font-semibold text-slate-700">-${keluar.toLocaleString('id-ID')}</span>`
            ],
            drillPayload: {
              badge: 'Drill-Down Log Mutasi Lokasi',
              title: `Riwayat Mutasi Stok — ${loc}`,
              subtitle: 'Dokumen pengiriman, penerimaan, penjualan, dan penyesuaian stok',
              summaryCards: [
                { label: 'Total Dokumen', val: `${docCount(sub)} Dokumen` },
                { label: 'Total Unit Masuk', val: `+${masuk.toLocaleString('id-ID')} Unit` },
                { label: 'Total Unit Keluar', val: `-${keluar.toLocaleString('id-ID')} Unit` }
              ],
              columns: ['No. Dokumen', 'Tanggal', 'Barang', 'Jenis Mutasi', 'Qty', 'Status'],
              items: [],
              load: { jenis: 'mutasi-lokasi', lokasi: loc },
              mapRow: (m) => ({
                searchKey: `${m.docNo} ${m.date} ${m.productName} ${m.moveType} ${m.status}`,
                cols: [
                  `<span class="font-mono font-semibold text-blue-700">${m.docNo}</span>`,
                  m.date,
                  m.productName,
                  m.moveType,
                  `<span class="font-bold ${m.qty > 0 ? 'text-teal-700' : 'text-rose-600'}">${m.qty > 0 ? '+' + m.qty : m.qty}</span>`,
                  `<span class="px-2 py-0.5 rounded-md text-[11px] font-semibold ${m.status === 'In-Transit' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-50 text-emerald-700'}">${m.status}</span>`
                ]
              })
            }
          };
        });

        document.getElementById('titleTable2').textContent = 'Ringkasan Mutasi Stok per Lokasi';
        document.getElementById('subTable2').textContent = 'Klik lokasi untuk drill-down dokumen mutasi';

      } else {
        state.table1.headers = ['Kategori Barang', 'Total Unit', 'Valuasi Stok (HPP)', 'Fast / Slow'];
        state.table1.rows = CATEGORIES.map((cat) => {
          const sub = stockBalances.filter((b) => b.category === cat);
          const totalQty = sub.reduce((s, b) => s + b.qty, 0);
          const totalVal = sub.reduce((s, b) => s + b.totalValue, 0);
          const fast = skuCount(sub.filter((b) => b.velocity === 'Fast-Moving'));
          const slow = skuCount(sub.filter((b) => b.velocity === 'Slow-Moving'));

          return {
            searchKey: cat,
            cells: [
              `<div class="font-bold text-slate-800">${cat}</div><div class="text-[11px] text-slate-400">Valuasi Harga Pokok</div>`,
              `<span class="font-medium">${totalQty.toLocaleString('id-ID')} Unit</span>`,
              `<span class="font-bold text-indigo-700">${formatRp(totalVal)}</span>`,
              `<span class="text-[11px] font-semibold"><span class="text-emerald-600">${fast} Fast</span> / <span class="text-rose-600">${slow} Slow</span></span>`
            ],
            drillPayload: {
              badge: 'Drill-Down Valuasi & Perputaran SKU',
              title: `Analisis Nilai & Perputaran SKU — ${cat}`,
              subtitle: 'Modal tertahan dan perputaran barang per SKU',
              summaryCards: [
                { label: 'Total Nilai Inventori', val: formatRp(totalVal) },
                { label: 'Total Stok Fisik', val: `${totalQty.toLocaleString('id-ID')} Unit` },
                { label: 'SKU Slow-Moving', val: `${slow} Posisi SKU` }
              ],
              columns: ['SKU & Nama Barang', 'Lokasi', 'Sisa Stok', 'Nilai Stok (HPP)', 'Terjual Des', 'Klasifikasi'],
              items: [],
              load: { jenis: 'stok-kategori', kategori: cat, urut: 'nilai' },
              mapRow: (b) => ({
                searchKey: `${b.sku} ${b.productName} ${b.location} ${b.velocity}`,
                cols: [
                  `<div class="font-semibold text-slate-800">${b.productName}</div><div class="text-[10px] text-slate-400">${b.sku}</div>`,
                  b.location,
                  `${b.qty} Unit`,
                  `<span class="font-bold text-indigo-700">${formatRp(b.totalValue)}</span>`,
                  `${b.sold30d} Unit`,
                  `<span class="px-2 py-0.5 rounded-full text-[11px] font-bold ${b.velocity === 'Fast-Moving' ? 'bg-emerald-50 text-emerald-700' : b.velocity === 'Slow-Moving' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700'}">${b.velocity}</span>`
                ]
              })
            }
          };
        });

        document.getElementById('titleTable1').textContent = 'Ringkasan Valuasi & Perputaran per Kategori';
        document.getElementById('subTable1').textContent = 'Klik kategori untuk drill-down SKU fast vs slow-moving';

        state.table2.headers = ['Lokasi Inventori', 'Total Unit', 'Nilai Aset (HPP)', 'Penyesuaian'];
        const locs = state.location === 'all' ? ALL_STOCK_LOCATIONS : [state.location];
        state.table2.rows = locs.map((loc) => {
          const subBal = stockBalances.filter((b) => b.location === loc);
          const subAdj = stockMoves.filter((m) => m.location === loc && m.moveType === 'Penyesuaian / Retur');
          const qty = subBal.reduce((s, b) => s + b.qty, 0);
          const val = subBal.reduce((s, b) => s + b.totalValue, 0);
          const adjVal = subAdj.reduce((s, m) => s + m.value, 0);

          return {
            searchKey: loc,
            cells: [
              `<div class="font-bold text-slate-800">${loc}</div><div class="text-[11px] text-slate-400">${skuCount(subBal)} SKU Aktif</div>`,
              `<span class="font-medium">${qty.toLocaleString('id-ID')}</span>`,
              `<span class="font-bold text-slate-900">${formatRp(val)}</span>`,
              `<span class="font-semibold text-rose-600">${formatCompactRp(adjVal)}</span>`
            ],
            drillPayload: {
              badge: 'Drill-Down Audit Penyesuaian Stok',
              title: `Log Penyesuaian & Retur Stok — ${loc}`,
              subtitle: 'Daftar kejadian penyesuaian atau retur stok pada lokasi terpilih',
              summaryCards: [
                { label: 'Nilai Aset Lokasi', val: formatRp(val) },
                { label: 'Kejadian Penyesuaian', val: `${docCount(subAdj)} Dokumen` },
                { label: 'Total Nilai Penyesuaian', val: formatRp(adjVal) }
              ],
              columns: ['No. Dokumen', 'Tanggal', 'Kategori', 'Barang', 'Selisih Qty', 'Nilai (HPP)'],
              items: [],
              load: { jenis: 'mutasi-adjust', lokasi: loc },
              mapRow: (m) => ({
                searchKey: `${m.docNo} ${m.date} ${m.category} ${m.productName}`,
                cols: [
                  `<span class="font-mono font-semibold text-blue-700">${m.docNo}</span>`,
                  m.date,
                  m.category,
                  m.productName,
                  `<span class="font-bold ${m.qty < 0 ? 'text-rose-600' : 'text-emerald-600'}">${m.qty > 0 ? '+' + m.qty : m.qty}</span>`,
                  `<span class="font-semibold">${formatRp(m.value)}</span>`
                ]
              })
            }
          };
        });

        document.getElementById('titleTable2').textContent = 'Ringkasan Valuasi & Audit Stok per Lokasi';
        document.getElementById('subTable2').textContent = 'Klik lokasi untuk drill-down log penyesuaian stok';
      }
    }

    function bindQrisButtons(containerEl) {
      containerEl.querySelectorAll('.btn-open-qris').forEach((btn) => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          openQrisModal(btn.dataset.qrisNota);
        });
      });
    }

    function renderPagedSummaryTable(tableNum) {
      const tblState = tableNum === 1 ? state.table1 : state.table2;
      const thead = document.getElementById(`theadTable${tableNum}`);
      const tbody = document.getElementById(`tbodyTable${tableNum}`);
      const pageInfo = document.getElementById(`pageInfoTable${tableNum}`);
      const pageNum = document.getElementById(`pageNumTable${tableNum}`);
      const prevBtn = document.getElementById(`prevTable${tableNum}`);
      const nextBtn = document.getElementById(`nextTable${tableNum}`);

      thead.innerHTML = `<tr>${tblState.headers.map((h, i) =>
        `<th class="py-3 px-4 ${i >= tblState.headers.length - 2 ? 'text-right' : ''}">${h}</th>`
      ).join('')}</tr>`;

      const filtered = tblState.rows.filter((r) =>
        !tblState.search || r.searchKey.toLowerCase().includes(tblState.search.toLowerCase())
      );

      const totalItems = filtered.length;
      const totalPages = Math.max(1, Math.ceil(totalItems / PAGE_SIZE));
      if (tblState.page > totalPages) tblState.page = totalPages;

      const startIdx = (tblState.page - 1) * PAGE_SIZE;
      const pageSlice = filtered.slice(startIdx, startIdx + PAGE_SIZE);

      if (pageSlice.length === 0) {
        tbody.innerHTML = `<tr><td colspan="${tblState.headers.length}" class="py-8 text-center text-slate-400">Tidak ada data ringkasan sesuai filter.</td></tr>`;
        pageInfo.textContent = 'Menampilkan 0 dari 0';
      } else {
        tbody.innerHTML = pageSlice.map((row, idx) => {
          const actualIdx = startIdx + idx;
          return `<tr data-tbl="${tableNum}" data-idx="${actualIdx}" class="summary-row hover:bg-blue-50/70 transition-colors cursor-pointer">
            ${row.cells.map((cell, cIdx) =>
              `<td class="py-3 px-4 ${cIdx >= row.cells.length - 2 ? 'text-right' : ''}">${cell}</td>`
            ).join('')}
          </tr>`;
        }).join('');

        pageInfo.textContent = `Menampilkan ${startIdx + 1}–${Math.min(startIdx + PAGE_SIZE, totalItems)} dari ${totalItems}`;
      }

      pageNum.textContent = `${tblState.page} / ${totalPages}`;
      prevBtn.disabled = tblState.page <= 1;
      nextBtn.disabled = tblState.page >= totalPages;

      tbody.querySelectorAll('.summary-row').forEach((tr) => {
        tr.addEventListener('click', () => {
          const item = filtered[Number(tr.dataset.idx)];
          if (item && item.drillPayload) openDrillModal(item.drillPayload);
        });
      });

      bindQrisButtons(tbody);
    }

    /**
     * ============================================================================
     * 8. MODAL DRILL-DOWN, MODAL EXPAND & MODAL BUKTI FOTO QRIS
     * ============================================================================
     */
    function openDrillModal(payload) {
      if (drillSearchTimer) clearTimeout(drillSearchTimer);
      state.drill = {
        page: 1,
        search: '',
        title: payload.title,
        subtitle: payload.subtitle,
        badge: payload.badge,
        summaryCards: payload.summaryCards || [],
        columns: payload.columns || [],
        allItems: payload.items || [],
        pageRows: [],
        total: (payload.items || []).length,
        load: payload.load || null,
        mapRow: payload.mapRow || null,
        failed: false
      };

      document.getElementById('searchDrill').value = '';
      document.getElementById('drillBadge').textContent = payload.badge;
      document.getElementById('drillTitle').textContent = payload.title;
      document.getElementById('drillSubtitle').textContent = payload.subtitle;

      document.getElementById('drillSummaryStrip').innerHTML = payload.summaryCards.map((sc) => `
        <div class="bg-slate-50 rounded-xl p-3 border border-slate-200/80">
          <div class="text-[11px] font-semibold uppercase text-slate-500">${sc.label}</div>
          <div class="text-sm sm:text-base font-extrabold text-slate-900 mt-0.5">${sc.val}</div>
        </div>
      `).join('');

      document.getElementById('drillTableHead').innerHTML = `<tr>${payload.columns.map((c) =>
        `<th class="py-2.5 px-3.5">${c}</th>`
      ).join('')}</tr>`;

      document.getElementById('drillModal').classList.remove('hidden');
      if (!payload.load) {
        renderDrillPage();
        return;
      }
      fetchDrillPage();
    }

    function fetchDrillPage() {
      const d = state.drill;
      if (!d.load) {
        renderDrillPage();
        return;
      }
      state.drillToken = (state.drillToken || 0) + 1;
      const token = state.drillToken;
      d.failed = false;
      document.getElementById('drillTableBody').innerHTML = `<tr><td colspan="${d.columns.length}" class="py-8 text-center text-slate-400">Memuat rincian...</td></tr>`;
      document.getElementById('prevDrill').disabled = true;
      document.getElementById('nextDrill').disabled = true;
      $.ajax({
        type: 'GET',
        url: DRILL_URL,
        dataType: 'json',
        data: Object.assign({
          tahun: REF_YEAR,
          periodType: state.periodType,
          periodValue: state.periodValue,
          outlet: state.location,
          lokasi: state.location,
          bayar: state.module === 'sales' ? state.context2 : 'all',
          kasir: state.module === 'sales' ? state.context1 : 'all',
          kategori: state.module === 'stock' ? state.context1 : 'all',
          status: state.module === 'stock' ? state.context2 : 'all',
          page: d.page,
          per_page: PAGE_SIZE,
          q: d.search || ''
        }, d.load),
        success: function (res) {
          if (state.drillToken !== token) return;
          const rows = (res && res.rows) ? res.rows : [];
          d.total = res && res.total != null ? Number(res.total) : rows.length;
          d.pageRows = d.mapRow ? rows.map(d.mapRow) : [];
          d.failed = !(res && res.status !== false);
          renderDrillPage();
        },
        error: function () {
          if (state.drillToken !== token) return;
          d.pageRows = [];
          d.total = 0;
          d.failed = true;
          renderDrillPage();
        }
      });
    }

    function renderDrillPage() {
      const d = state.drill;
      var slice;
      var total;
      var startIdx;
      if (d.load) {
        slice = d.pageRows || [];
        total = d.total || 0;
        startIdx = (d.page - 1) * PAGE_SIZE;
      } else {
        const filtered = (d.allItems || []).filter((it) =>
          !d.search || it.searchKey.toLowerCase().includes(d.search.toLowerCase())
        );
        total = filtered.length;
        const localPages = Math.max(1, Math.ceil(total / PAGE_SIZE));
        if (d.page > localPages) d.page = localPages;
        startIdx = (d.page - 1) * PAGE_SIZE;
        slice = filtered.slice(startIdx, startIdx + PAGE_SIZE);
      }

      const totalPages = Math.max(1, Math.ceil(total / PAGE_SIZE));
      const tbody = document.getElementById('drillTableBody');
      if (slice.length === 0) {
        const emptyText = d.failed ? 'Gagal memuat rincian.' : 'Tidak ada rincian data ditemukan.';
        tbody.innerHTML = `<tr><td colspan="${d.columns.length}" class="py-8 text-center text-slate-400">${emptyText}</td></tr>`;
        document.getElementById('drillPageInfo').textContent = total > 0 ? `Menampilkan 0 dari ${total}` : 'Menampilkan 0 dari 0';
      } else {
        tbody.innerHTML = slice.map((it) => `
          <tr class="hover:bg-slate-50">
            ${it.cols.map((col) => `<td class="py-2.5 px-3.5">${col}</td>`).join('')}
          </tr>
        `).join('');
        document.getElementById('drillPageInfo').textContent = `Menampilkan ${startIdx + 1}–${Math.min(startIdx + PAGE_SIZE, total)} dari ${total}`;
      }

      document.getElementById('drillPageNum').textContent = `${d.page} / ${totalPages}`;
      document.getElementById('prevDrill').disabled = d.page <= 1;
      document.getElementById('nextDrill').disabled = d.page >= totalPages;

      bindQrisButtons(tbody);
    }

    function copyChartColor(color, fallback) {
      if (typeof color === 'string') return color;
      if (Array.isArray(color) && color.every((item) => typeof item === 'string')) return color.slice();
      return fallback;
    }

    function cloneChartConfig(cfg) {
      const scales = {};
      const sourceScales = (cfg.options && cfg.options.scales) || {};
      Object.keys(sourceScales).forEach((key) => {
        const scale = sourceScales[key] || {};
        scales[key] = {
          beginAtZero: true,
          position: scale.position,
          grid: scale.grid ? { drawOnChartArea: scale.grid.drawOnChartArea !== false } : undefined,
          ticks: {
            font: { size: 11 },
            callback: scale.ticks && scale.ticks.callback ? scale.ticks.callback : undefined
          }
        };
      });
      const legend = cfg.options && cfg.options.plugins && cfg.options.plugins.legend;
      return {
        type: cfg.type,
        data: {
          labels: Array.isArray(cfg.data.labels) ? cfg.data.labels.slice() : [],
          datasets: (cfg.data.datasets || []).map((ds) => ({
            label: ds.label,
            data: Array.isArray(ds.data) ? ds.data.map((value) => (value && typeof value === 'object' ? Number(value.y) || 0 : value)) : [],
            backgroundColor: copyChartColor(ds.backgroundColor, '#2563eb'),
            borderColor: copyChartColor(ds.borderColor, '#2563eb'),
            borderWidth: ds.borderWidth,
            type: ds.type,
            yAxisID: ds.yAxisID,
            borderRadius: ds.borderRadius,
            pointRadius: ds.pointRadius,
            fill: ds.fill,
            tension: ds.tension
          }))
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: cfg.options && cfg.options.cutout,
          plugins: legend ? { legend: { position: legend.position || 'bottom', labels: { font: { size: 12 } } } } : {},
          scales: Object.keys(scales).length ? scales : undefined
        }
      };
    }

    function openExpandModal(slot) {
      const payload = state.expandPayloads[slot];
      if (!payload || !payload.chartConfig) return;
      state.expandActive = slot;

      document.getElementById('expandTitle').textContent = payload.title;
      document.getElementById('expandSubtitle').textContent = payload.subtitle;

      document.getElementById('expandMetricStrip').innerHTML = payload.metrics.map((m) => `
        <div class="bg-slate-50 rounded-xl p-3 border border-slate-200/80">
          <div class="text-[11px] font-semibold uppercase text-slate-500">${m.label}</div>
          <div class="text-sm sm:text-base font-extrabold text-slate-900 mt-0.5">${m.val}</div>
        </div>
      `).join('');

      document.getElementById('expandTableHead').innerHTML = `<tr>${payload.headers.map((h) =>
        `<th class="py-2.5 px-4">${h}</th>`
      ).join('')}</tr>`;

      document.getElementById('expandTableBody').innerHTML = payload.rows.map((r) => `
        <tr class="hover:bg-slate-50">
          ${r.map((cell) => `<td class="py-2.5 px-4 font-medium">${cell}</td>`).join('')}
        </tr>
      `).join('');

      document.getElementById('expandModal').classList.remove('hidden');
      if (chartInstances.expand) {
        chartInstances.expand.destroy();
        chartInstances.expand = null;
      }
      const clonedConfig = cloneChartConfig(payload.chartConfig);
      requestAnimationFrame(() => {
        chartInstances.expand = new Chart(document.getElementById('canvasExpandModal'), clonedConfig);
      });
    }

    function downloadExpandCsv() {
      const payload = state.expandActive ? state.expandPayloads[state.expandActive] : null;
      if (!payload || !payload.headers || !payload.rows) return;
      const lines = [payload.headers, ...payload.rows].map((row) =>
        row.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(',')
      );
      const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = payload.csvName || 'saku-export.csv';
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      URL.revokeObjectURL(url);
      showToast(`File ${payload.csvName} berhasil diunduh.`);
    }

    // --- PEMERIKSAAN & UPLOAD BUKTI FOTO QRIS ---
    function applyQrisZoom() {
      document.getElementById('qrisZoomContainer').style.transform = `scale(${state.qrisZoom})`;
      document.getElementById('qrisZoomLabel').textContent = `${Math.round(state.qrisZoom * 100)}%`;
    }

    function openQrisModal(notaNo) {
      const tx = SALES_TX.find((t) => t.notaNo === notaNo);
      if (!tx) return;

      state.qrisActiveNotaNo = notaNo;
      state.qrisPendingDataUrl = tx.qrisCustomDataUrl || null;
      state.qrisZoom = 1;
      applyQrisZoom();

      document.getElementById('qrisModalTitle').textContent = `Bukti Foto QRIS — ${tx.notaNo}`;
      document.getElementById('qrisModalSubtitle').textContent = `${tx.outlet} • ${tx.date} • Kasir ${tx.cashier}`;

      document.getElementById('qrisInfoNota').textContent = tx.notaNo;
      document.getElementById('qrisInfoOutlet').textContent = `${tx.date} • ${tx.outlet}`;
      document.getElementById('qrisInfoCashier').textContent = `Kasir ${tx.cashier}`;
      document.getElementById('qrisInfoItem').textContent = `${tx.productName} (${tx.qty}x)`;
      document.getElementById('qrisInfoRef').textContent = tx.qrisRef || '-';
      document.getElementById('qrisInfoAmount').textContent = formatRp(tx.total);

      document.getElementById('qrisVerifyStatus').value = tx.qrisPhotoStatus || 'Perlu Cek Foto';
      document.getElementById('qrisVerifyNote').value = tx.qrisNote || '';
      document.getElementById('qrisFileInput').value = '';

      // Update struk preview SVG / foto unggahan
      document.getElementById('qrisSvgNota').textContent = `Nota: ${tx.notaNo}`;
      document.getElementById('qrisSvgMeta').textContent = `${tx.date} • Kasir ${tx.cashier}`;
      document.getElementById('qrisSvgRef').textContent = `REF: ${tx.qrisRef || '-'}`;
      document.getElementById('qrisSvgAmount').textContent = formatRp(tx.total);

      const imgEl = document.getElementById('qrisUploadedImg');
      const svgEl = document.getElementById('qrisDefaultSvg');
      if (tx.qrisCustomDataUrl) {
        imgEl.src = tx.qrisCustomDataUrl;
        imgEl.classList.remove('hidden');
        svgEl.classList.add('hidden');
        document.getElementById('qrisPhotoMeta').textContent = `File terunggah: ${tx.qrisPhotoName || 'bukti-qris.jpg'}`;
      } else {
        imgEl.classList.add('hidden');
        svgEl.classList.remove('hidden');
        document.getElementById('qrisPhotoMeta').textContent = `Foto struk QRIS: ${tx.qrisPhotoName || 'bukti-qris.jpg'} (Gunakan tombol Upload untuk ganti foto)`;
      }

      document.getElementById('qrisModal').classList.remove('hidden');
      if (tx.payment === 'QRIS' && tx.hasFoto && !tx.qrisCustomDataUrl) {
        $.get(QRIS_URL, { no_jual: tx.notaNo }, function (res) {
          const foto = (res && (res.foto_data || (res.data && res.data.foto_data))) || '';
          if (!foto) return;
          tx.qrisCustomDataUrl = foto;
          const imgEl = document.getElementById('qrisUploadedImg');
          const svgEl = document.getElementById('qrisDefaultSvg');
          imgEl.src = foto;
          imgEl.classList.remove('hidden');
          svgEl.classList.add('hidden');
          document.getElementById('qrisPhotoMeta').textContent = `File terunggah: ${tx.qrisPhotoName || 'bukti-qris.jpg'}`;
        });
      }
    }

    function saveQrisCheck() {
      const tx = SALES_TX.find((t) => t.notaNo === state.qrisActiveNotaNo);
      if (!tx) return;
      const statusFoto = document.getElementById('qrisVerifyStatus').value;
      const catatan = document.getElementById('qrisVerifyNote').value.trim();
      $.ajax({
        type: 'POST',
        url: QRIS_URL,
        dataType: 'json',
        data: {
          no_jual: tx.notaNo,
          status_foto: statusFoto,
          catatan: catatan,
          foto_nama: tx.qrisPhotoName || '',
          foto_data: state.qrisPendingDataUrl || ''
        },
        success: function (res) {
          if (!res || res.status === false) {
            showToast((res && res.message) ? res.message : 'Gagal menyimpan cek foto QRIS');
            return;
          }
          tx.qrisPhotoStatus = statusFoto;
          tx.qrisNote = catatan;
          if (state.qrisPendingDataUrl) {
            tx.qrisCustomDataUrl = state.qrisPendingDataUrl;
            tx.hasFoto = true;
          }
          document.getElementById('qrisModal').classList.add('hidden');
          showToast(`Status foto QRIS ${tx.notaNo} disimpan: ${tx.qrisPhotoStatus}`);
          refreshAll();
          if (!document.getElementById('drillModal').classList.contains('hidden')) {
            document.getElementById('drillModal').classList.add('hidden');
          }
        },
        error: function () {
          showToast('Gagal menyimpan cek foto QRIS');
        }
      });
    }

    function showToast(msg) {
      const box = document.getElementById('toastBox');
      document.getElementById('toastMessage').textContent = msg;
      box.classList.remove('hidden');
      clearTimeout(window._tTimer);
      window._tTimer = setTimeout(() => box.classList.add('hidden'), 3000);
    }

    /**
     * ============================================================================
     * 9. ORCHESTRATOR & EVENT BINDINGS
     * ============================================================================
     */
    function updateTabStyles() {
      document.querySelectorAll('.module-tab').forEach((btn) => {
        if (btn.getAttribute('aria-disabled') === 'true') {
          btn.className = 'module-tab flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs sm:text-sm font-bold text-slate-500 opacity-50 cursor-not-allowed';
          return;
        }
        const active = btn.dataset.module === state.module;
        btn.className = active
          ? 'module-tab flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs sm:text-sm font-bold transition-all bg-blue-600 text-white shadow-sm cursor-pointer'
          : 'module-tab flex items-center gap-2 px-3.5 py-2 rounded-lg text-xs sm:text-sm font-bold transition-all text-slate-300 hover:text-white cursor-pointer';
      });

      document.querySelectorAll('.role-tab').forEach((btn) => {
        const active = btn.dataset.role === state.role;
        if (active && state.role === 'operasional') {
          btn.className = 'role-tab flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-amber-500 text-slate-950 shadow-sm cursor-pointer';
        } else if (active && state.role === 'manajemen') {
          btn.className = 'role-tab flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-indigo-600 text-white shadow-sm cursor-pointer';
        } else {
          btn.className = 'role-tab flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-slate-300 hover:text-white cursor-pointer';
        }
      });
    }

    function refreshAll() {
      updateTabStyles();
      renderContextBanner();

      const salesData = getFilteredSales();
      const notaData = getFilteredNotas();
      const closingData = getFilteredClosings();
      const stockBalances = getFilteredStockBalances();
      const stockMoves = getFilteredStockMovements();

      const pSel = document.getElementById('filterPeriodValue');
      const pText = pSel.options[pSel.selectedIndex]?.text || '';
      document.getElementById('activeFilterSummary').textContent =
        `${state.module === 'sales' ? 'Penjualan & Kasir' : 'Stok & Inventori'} • ${pText} • ${state.location === 'all' ? 'Semua Lokasi' : state.location}`;

      renderKPIs(salesData, notaData, closingData, stockBalances, stockMoves);
      renderCharts(salesData, notaData, closingData, stockBalances, stockMoves);
      buildSummaryTablesData(salesData, notaData, closingData, stockBalances, stockMoves);
      renderPagedSummaryTable(1);
      renderPagedSummaryTable(2);
    }

    function bindDashboardEvents() {
      document.querySelectorAll('.module-tab').forEach((btn) => {
        btn.addEventListener('click', () => {
          if (btn.getAttribute('aria-disabled') === 'true') return;
          state.module = btn.dataset.module;
          state.table1.page = 1;
          state.table2.page = 1;
          state.table1.search = '';
          state.table2.search = '';
          document.getElementById('searchTable1').value = '';
          document.getElementById('searchTable2').value = '';
          syncModuleFilters();
          refreshAll();
        });
      });

      document.querySelectorAll('.role-tab').forEach((btn) => {
        btn.addEventListener('click', () => {
          state.role = btn.dataset.role;
          state.table1.page = 1;
          state.table2.page = 1;
          refreshAll();
        });
      });

      document.getElementById('filterPeriodType').addEventListener('change', (e) => {
        state.periodType = e.target.value;
        state.table1.page = 1;
        state.table2.page = 1;
        syncPeriodDropdown();
        refreshAll();
      });

      document.getElementById('filterPeriodValue').addEventListener('change', (e) => {
        state.periodValue = e.target.value;
        state.table1.page = 1;
        state.table2.page = 1;
        refreshAll();
      });

      ['filterLocation', 'filterContext1', 'filterContext2'].forEach((id, idx) => {
        const keys = ['location', 'context1', 'context2'];
        document.getElementById(id).addEventListener('change', (e) => {
          state[keys[idx]] = e.target.value;
          state.table1.page = 1;
          state.table2.page = 1;
          refreshAll();
        });
      });

      document.getElementById('searchTable1').addEventListener('input', (e) => {
        state.table1.search = e.target.value;
        state.table1.page = 1;
        renderPagedSummaryTable(1);
      });
      document.getElementById('prevTable1').addEventListener('click', () => {
        if (state.table1.page > 1) { state.table1.page--; renderPagedSummaryTable(1); }
      });
      document.getElementById('nextTable1').addEventListener('click', () => {
        state.table1.page++; renderPagedSummaryTable(1);
      });

      document.getElementById('searchTable2').addEventListener('input', (e) => {
        state.table2.search = e.target.value;
        state.table2.page = 1;
        renderPagedSummaryTable(2);
      });
      document.getElementById('prevTable2').addEventListener('click', () => {
        if (state.table2.page > 1) { state.table2.page--; renderPagedSummaryTable(2); }
      });
      document.getElementById('nextTable2').addEventListener('click', () => {
        state.table2.page++; renderPagedSummaryTable(2);
      });

      document.getElementById('searchDrill').addEventListener('input', (e) => {
        state.drill.search = e.target.value;
        state.drill.page = 1;
        if (!state.drill.load) {
          renderDrillPage();
          return;
        }
        if (drillSearchTimer) clearTimeout(drillSearchTimer);
        drillSearchTimer = setTimeout(function () { fetchDrillPage(); }, 350);
      });
      document.getElementById('prevDrill').addEventListener('click', () => {
        if (state.drill.page <= 1) return;
        state.drill.page--;
        if (state.drill.load) fetchDrillPage();
        else renderDrillPage();
      });
      document.getElementById('nextDrill').addEventListener('click', () => {
        const totalPages = Math.max(1, Math.ceil((state.drill.total || 0) / PAGE_SIZE));
        if (state.drill.page >= totalPages) return;
        state.drill.page++;
        if (state.drill.load) fetchDrillPage();
        else renderDrillPage();
      });
      document.getElementById('btnCloseDrill').addEventListener('click', () => {
        document.getElementById('drillModal').classList.add('hidden');
      });
      document.getElementById('drillModal').addEventListener('click', (e) => {
        if (e.target.id === 'drillModal') document.getElementById('drillModal').classList.add('hidden');
      });

      document.querySelectorAll('[data-expand]').forEach((btn) => {
        btn.addEventListener('click', () => openExpandModal(btn.getAttribute('data-expand')));
      });
      document.getElementById('btnCloseExpand').addEventListener('click', () => {
        document.getElementById('expandModal').classList.add('hidden');
      });
      document.getElementById('expandModal').addEventListener('click', (e) => {
        if (e.target.id === 'expandModal') document.getElementById('expandModal').classList.add('hidden');
      });
      document.getElementById('btnExportCsv').addEventListener('click', downloadExpandCsv);

      // Modal Foto QRIS Events
      document.getElementById('btnCloseQris').addEventListener('click', () => {
        document.getElementById('qrisModal').classList.add('hidden');
      });
      document.getElementById('qrisModal').addEventListener('click', (e) => {
        if (e.target.id === 'qrisModal') document.getElementById('qrisModal').classList.add('hidden');
      });
      document.getElementById('btnZoomIn').addEventListener('click', () => {
        state.qrisZoom = Math.min(2.5, +(state.qrisZoom + 0.25).toFixed(2));
        applyQrisZoom();
      });
      document.getElementById('btnZoomOut').addEventListener('click', () => {
        state.qrisZoom = Math.max(0.5, +(state.qrisZoom - 0.25).toFixed(2));
        applyQrisZoom();
      });
      document.getElementById('btnZoomReset').addEventListener('click', () => {
        state.qrisZoom = 1;
        applyQrisZoom();
      });
      document.getElementById('qrisFileInput').addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => {
          state.qrisPendingDataUrl = reader.result;
          const imgEl = document.getElementById('qrisUploadedImg');
          imgEl.src = reader.result;
          imgEl.classList.remove('hidden');
          document.getElementById('qrisDefaultSvg').classList.add('hidden');
          document.getElementById('qrisPhotoMeta').textContent = `File dipilih: ${file.name} (Klik Simpan untuk menyimpan)`;
          const tx = SALES_TX.find((t) => t.notaNo === state.qrisActiveNotaNo);
          if (tx) tx.qrisPhotoName = file.name;
        };
        reader.readAsDataURL(file);
      });
      document.getElementById('btnSaveQrisCheck').addEventListener('click', saveQrisCheck);

      document.getElementById('btnResetFilters').addEventListener('click', () => {
        state.periodType = 'month';
        state.table1.page = 1;
        state.table2.page = 1;
        state.table1.search = '';
        state.table2.search = '';
        document.getElementById('filterPeriodType').value = 'month';
        document.getElementById('searchTable1').value = '';
        document.getElementById('searchTable2').value = '';
        syncPeriodDropdown();
        syncModuleFilters();
        refreshAll();
        showToast('Filter dikembalikan ke pengaturan awal.');
      });

      syncPeriodDropdown();
      syncModuleFilters();
      refreshAll();
    }

    function applyPayload(p) {
      REF_DATE = p.refDate;
      REF_YEAR = String(p.year);
      REF_MONTH = String(p.refDate).slice(0, 7);
      STORE_OUTLETS = p.outlets || [];
      ALL_STOCK_LOCATIONS = p.locations || [];
      CASHIERS = p.cashiers || [];
      PAYMENTS = (p.payments && p.payments.length) ? p.payments : ['Tunai', 'QRIS'];
      CATEGORIES = p.categories || [];
      ALL_MONTHS = p.months || [];
      MONTH_SHORT = p.monthShort || {};
      MONTH_FULL = p.monthFull || {};
      QUARTER_LABELS = p.quarterLabels || {};
      SEMESTER_LABELS = p.semesterLabels || {};
      clearList(SALES_TX);
      clearList(NOTA_TX);
      clearList(DAILY_CLOSINGS);
      clearList(STOCK_BALANCES);
      clearList(STOCK_MOVEMENTS);
      (p.sales || []).forEach((r) => SALES_TX.push(r));
      (p.notas || []).forEach((r) => NOTA_TX.push(r));
      (p.closings || []).forEach((r) => DAILY_CLOSINGS.push(r));
      (p.stocks || []).forEach((r) => STOCK_BALANCES.push(r));
      (p.movements || []).forEach((r) => STOCK_MOVEMENTS.push(r));
      const badge = document.getElementById('badgeYearActive');
      const sub = document.getElementById('subtitleDate');
      if (badge) badge.textContent = 'Data ' + REF_YEAR + ' Aktif';
      if (sub) sub.textContent = 'Acuan Hari Ini: ' + (p.refDateLabel || REF_DATE) + ' • Rekap Harian per Kasir';
      const typeSel = document.getElementById('filterPeriodType');
      if (typeSel && typeSel.options.length >= 5) {
        typeSel.options[0].text = 'Hari Ini (' + (p.refDateLabel || REF_DATE) + ')';
        typeSel.options[1].text = 'Bulan (Jan – Des ' + REF_YEAR + ')';
        typeSel.options[2].text = 'Triwulan (Q1 – Q4 ' + REF_YEAR + ')';
        typeSel.options[3].text = 'Semester (S1 – S2 ' + REF_YEAR + ')';
        typeSel.options[4].text = 'Tahun (' + REF_YEAR + ' Penuh)';
      }
      if (p.truncated) {
        showToast('Data penjualan dibatasi 30.000 baris terakhir pada tahun berjalan.');
      }
    }

    function hideDashLoading() {
      var root = document.getElementById('saku-pos-dash');
      var box = document.getElementById('sakuDashLoading');
      if (root) root.classList.remove('is-loading');
      if (box) box.classList.add('is-hidden');
    }

    function loadMonitoring(done) {
      $.ajax({
        type: 'GET',
        url: API_URL,
        dataType: 'json',
        data: { tahun: REF_YEAR || '' },
        success: function (res) {
          if (!res || res.status === false) {
            showToast((res && res.message) ? res.message : 'Gagal memuat data monitoring');
            if (done) done();
            hideDashLoading();
            return;
          }
          applyPayload(res);
          if (done) done();
          hideDashLoading();
        },
        error: function () {
          showToast('Gagal menghubungi API monitoring penjualan dan stok');
          if (done) done();
          hideDashLoading();
        }
      });
    }

    function bootDashboard() {
      if (typeof Chart === 'undefined') {
        setTimeout(bootDashboard, 80);
        return;
      }
      const root = document.getElementById('saku-pos-dash');
      loadMonitoring(function () {
        if (root && root.dataset.bound === '1') {
          syncPeriodDropdown();
          syncModuleFilters();
          refreshAll();
          return;
        }
        if (root) root.dataset.bound = '1';
        bindDashboardEvents();
      });
    }
    function fitDashToSidebar() {
      var dash = document.getElementById('saku-pos-dash');
      if (!dash) return;
      dash.style.setProperty('--saku-side-pull', '0px');
      var edge = 0;
      var nodes = document.querySelectorAll('.main-menu, .sub-menu');
      var i;
      for (i = 0; i < nodes.length; i++) {
        var rect = nodes[i].getBoundingClientRect();
        if (rect.width < 8 || rect.right <= 0) continue;
        if (rect.right > edge) edge = rect.right;
      }
      var gap = dash.getBoundingClientRect().left - edge;
      var pull = gap - 8;
      if (pull < 0) pull = 0;
      dash.style.setProperty('--saku-side-pull', pull + 'px');
    }

    fitDashToSidebar();
    window.addEventListener('resize', fitDashToSidebar);
    var appBox = document.getElementById('app-container');
    if (appBox && window.MutationObserver) {
      new MutationObserver(fitDashToSidebar).observe(appBox, { attributes: true, attributeFilter: ['class'] });
    }
    var pageMain = document.querySelector('main.default-transition');
    if (pageMain) pageMain.addEventListener('transitionend', fitDashToSidebar);
    setTimeout(fitDashToSidebar, 350);
    bootDashboard();
  })();
  </script>

</div>
