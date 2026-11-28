import { Head, Link, useForm } from '@inertiajs/react';
import { FormEventHandler } from 'react';
import { useTranslation } from 'react-i18next';
import { ArrowLeft, ArrowRight, Check, Database as DatabaseIcon, DatabaseBackup, LoaderCircle, Settings2, ShieldCheck, TriangleAlert } from 'lucide-react';

const steps = ['Welcome', 'Requirements', 'Permissions', 'Environment', 'Database'];

export default function Database() {
    const { t } = useTranslation();
    const { post, processing, errors } = useForm();

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('installer.database.store'));
    };

    return (
        <>
            <Head title={t('Installation - Database Setup')} />
            <main className="flex min-h-screen items-center bg-[#f4f7f5] px-4 py-4 text-[#052638] sm:px-6 sm:py-6 lg:px-8">
                <div className="mx-auto w-full max-w-6xl">
                    <header className="mb-6 flex items-center justify-between">
                        <Link href={route('installer.welcome')} className="inline-flex items-center rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981] focus-visible:ring-offset-4" aria-label="ErpZen installation home">
                            <img src="/erpzen-logo.png" alt="ERPZEN" className="h-9 w-[180px] object-contain object-left" />
                        </Link>
                        <span className="hidden rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-600 sm:inline-flex">Installation wizard</span>
                    </header>

                    <nav aria-label="Installation progress" className="mb-5 rounded-2xl border border-gray-200/80 bg-white px-5 py-4 shadow-sm sm:px-7">
                        <ol className="grid grid-cols-5 gap-2">
                            {steps.map((step, index) => {
                                const complete = index < 4;
                                const current = index === 4;
                                return (
                                    <li key={step} aria-current={current ? 'step' : undefined} className="relative flex min-w-0 flex-col items-center gap-2 text-center">
                                        {index < steps.length - 1 && (
                                            <span className={'absolute left-[calc(50%+17px)] right-[calc(-50%+17px)] top-[15px] h-0.5 ' + (complete ? 'bg-[#10B981]' : 'bg-gray-200')} aria-hidden="true" />
                                        )}
                                        <span className={'relative z-10 flex h-8 w-8 items-center justify-center rounded-full border text-xs font-bold ' + (complete ? 'border-[#10B981] bg-[#10B981] text-[#052638]' : current ? 'border-[#10B981] bg-[#ECFDF5] text-[#047857] ring-4 ring-[#ECFDF5]' : 'border-gray-200 bg-white text-gray-400')}>
                                            {complete ? <Check className="h-4 w-4" aria-hidden="true" /> : String(index + 1).padStart(2, '0')}
                                        </span>
                                        <span className={'truncate text-[11px] font-semibold sm:text-sm ' + (current ? 'text-[#047857]' : complete ? 'text-gray-700' : 'text-gray-400')}>{t(step)}</span>
                                    </li>
                                );
                            })}
                        </ol>
                    </nav>

                    <section className="overflow-hidden rounded-2xl border border-gray-200/80 bg-white shadow-[0_18px_55px_-35px_rgba(5,38,56,0.25)]">
                        <div className="border-b border-gray-100 px-6 py-5 sm:px-9 sm:py-6">
                            <div className="flex items-start gap-4">
                                <span className="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#ECFDF5] text-[#047857]">
                                    <DatabaseIcon className="h-5 w-5" aria-hidden="true" />
                                </span>
                                <div>
                                    <p className="text-xs font-bold uppercase tracking-[0.14em] text-[#059669]">Step 05 <span className="mx-1 text-gray-300">/</span> 05</p>
                                    <h1 className="mt-1 text-2xl font-bold tracking-tight text-[#052638] sm:text-3xl">{t('Database Setup')}</h1>
                                    <p className="mt-1.5 max-w-2xl text-sm font-medium leading-6 text-gray-600">Prepare your database with ErpZen’s tables, initial records and system settings.</p>
                                </div>
                            </div>
                        </div>

                        <div className="px-6 py-6 sm:px-9 sm:py-7">
                            {(errors as any).database && (
                                <div role="alert" className="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4">
                                    <TriangleAlert className="mt-0.5 h-5 w-5 shrink-0 text-red-700" aria-hidden="true" />
                                    <div>
                                        <h2 className="text-sm font-bold text-red-900">Database setup could not be completed</h2>
                                        <p className="mt-1 text-sm font-medium leading-5 text-red-800">{(errors as any).database}</p>
                                    </div>
                                </div>
                            )}

                            <h2 className="mb-4 text-sm font-bold text-gray-800">What this step will do</h2>
                            <div className="grid gap-3 md:grid-cols-3">
                                <div className="flex items-start gap-3 rounded-xl border border-gray-200 bg-gray-50/70 p-4">
                                    <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#ECFDF5] text-[#047857]">
                                        <DatabaseBackup className="h-4 w-4" aria-hidden="true" />
                                    </span>
                                    <div>
                                        <h3 className="text-sm font-bold text-gray-800">Create database tables</h3>
                                        <p className="mt-1 text-xs font-medium leading-5 text-gray-600">Run ErpZen database migrations.</p>
                                    </div>
                                </div>
                                <div className="flex items-start gap-3 rounded-xl border border-gray-200 bg-gray-50/70 p-4">
                                    <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#ECFDF5] text-[#047857]">
                                        <Settings2 className="h-4 w-4" aria-hidden="true" />
                                    </span>
                                    <div>
                                        <h3 className="text-sm font-bold text-gray-800">Load initial data</h3>
                                        <p className="mt-1 text-xs font-medium leading-5 text-gray-600">Seed roles, permissions and system settings.</p>
                                    </div>
                                </div>
                                <div className="flex items-start gap-3 rounded-xl border border-gray-200 bg-gray-50/70 p-4">
                                    <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#ECFDF5] text-[#047857]">
                                        <ShieldCheck className="h-4 w-4" aria-hidden="true" />
                                    </span>
                                    <div>
                                        <h3 className="text-sm font-bold text-gray-800">Enable ERP modules</h3>
                                        <p className="mt-1 text-xs font-medium leading-5 text-gray-600">Prepare available modules for first use.</p>
                                    </div>
                                </div>
                            </div>

                            <div className="mt-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3.5">
                                <TriangleAlert className="mt-0.5 h-4 w-4 shrink-0 text-amber-800" aria-hidden="true" />
                                <p className="text-xs font-medium leading-5 text-amber-900">This setup recreates database tables. Use a new or empty database; existing tables in the selected database will be replaced.</p>
                            </div>
                        </div>

                        <form onSubmit={submit}>
                            {processing && (
                                <div className="fixed inset-0 z-50 flex items-center justify-center bg-[#052638]/40 px-4 backdrop-blur-[2px]" role="status" aria-live="polite">
                                    <div className="w-full max-w-sm rounded-2xl bg-white p-7 text-center shadow-2xl">
                                        <span className="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#ECFDF5] text-[#047857]">
                                            <LoaderCircle className="h-6 w-6 animate-spin" aria-hidden="true" />
                                        </span>
                                        <h2 className="mt-4 text-lg font-bold text-[#052638]">{t('Setting up database...')}</h2>
                                        <p className="mt-1 text-sm font-medium text-gray-600">Creating tables and preparing ErpZen. Keep this page open.</p>
                                    </div>
                                </div>
                            )}
                            <footer className="flex flex-col-reverse gap-3 border-t border-gray-100 bg-gray-50/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-9">
                                <Link href={route('installer.environment')} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981] focus-visible:ring-offset-2">
                                    <ArrowLeft className="h-4 w-4" aria-hidden="true" />
                                    {t('Back')}
                                </Link>
                                <button type="submit" disabled={processing} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#10B981] px-5 py-2.5 text-sm font-bold text-[#052638] transition-colors hover:bg-[#059669] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981] focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-60">
                                    {processing ? t('Setting up Database...') : t('Setup Database')}
                                    {!processing && <ArrowRight className="h-4 w-4" aria-hidden="true" />}
                                </button>
                            </footer>
                        </form>
                    </section>
                    <p className="mt-3 text-center text-xs font-medium text-gray-500">Your setup details stay on this server.</p>
                </div>
            </main>
        </>
    );
}
