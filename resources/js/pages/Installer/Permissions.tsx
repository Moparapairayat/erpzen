import { Head, Link } from '@inertiajs/react';
import { useTranslation } from 'react-i18next';
import { ArrowLeft, ArrowRight, Check, CheckCircle2, Circle, FolderKey, X } from 'lucide-react';

interface Permission {
    name: string;
    path: string;
    check: boolean;
}

interface Props {
    permissions: Record<string, Permission>;
}

const steps = ['Welcome', 'Requirements', 'Permissions', 'Environment', 'Database'];

export default function Permissions({ permissions }: Props) {
    const { t } = useTranslation();
    const entries = Object.entries(permissions);
    const passedCount = entries.filter(([, permission]) => permission.check).length;
    const allPassed = passedCount === entries.length;

    return (
        <>
            <Head title={t('Installation - Permissions')} />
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
                                const complete = index < 2;
                                const current = index === 2;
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
                            <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div className="flex items-start gap-4">
                                    <span className="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#ECFDF5] text-[#047857]">
                                        <FolderKey className="h-5 w-5" aria-hidden="true" />
                                    </span>
                                    <div>
                                        <p className="text-xs font-bold uppercase tracking-[0.14em] text-[#059669]">Step 03 <span className="mx-1 text-gray-300">/</span> 05</p>
                                        <h1 className="mt-1 text-2xl font-bold tracking-tight text-[#052638] sm:text-3xl">{t('File Permissions')}</h1>
                                        <p className="mt-1.5 max-w-xl text-sm font-medium leading-6 text-gray-600">Check that ErpZen can write to the folders needed during installation.</p>
                                    </div>
                                </div>
                                <div className={'flex shrink-0 items-center gap-2 self-start rounded-full px-3.5 py-2 text-sm font-semibold sm:self-center ' + (allPassed ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-amber-50 text-amber-800')}>
                                    {allPassed ? <CheckCircle2 className="h-4 w-4" aria-hidden="true" /> : <Circle className="h-3.5 w-3.5" aria-hidden="true" />}
                                    {passedCount} / {entries.length} folders writable
                                </div>
                            </div>
                        </div>

                        <div className="px-6 py-5 sm:px-9 sm:py-6">
                            <div className="mb-4">
                                <h2 className="text-sm font-bold text-gray-800">Folder access</h2>
                                <p className="mt-1 text-xs font-medium text-gray-500">Each required directory must be writable by your web server.</p>
                            </div>
                            <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                {entries.map(([key, permission]) => (
                                    <div key={key} className={'flex min-h-[88px] flex-col justify-between gap-3 rounded-xl border p-4 ' + (permission.check ? 'border-emerald-100 bg-[#F7FCF9]' : 'border-red-100 bg-red-50/70')}>
                                        <div className="min-w-0">
                                            <p className="truncate text-sm font-semibold text-gray-800">{permission.name}</p>
                                            <p className="mt-1 truncate font-mono text-xs font-medium text-gray-500" title={permission.path}>{permission.path}</p>
                                        </div>
                                        <span className={'inline-flex w-fit items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold ' + (permission.check ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800')}>
                                            {permission.check ? <Check className="h-3.5 w-3.5" aria-hidden="true" /> : <X className="h-3.5 w-3.5" aria-hidden="true" />}
                                            {permission.check ? t('Writable') : t('Not Writable')}
                                        </span>
                                    </div>
                                ))}
                            </div>

                            {!allPassed && (
                                <aside className="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 sm:p-5">
                                    <h2 className="text-sm font-bold text-amber-900">{t('Fix Permissions')}</h2>
                                    <p className="mt-1 text-sm font-medium text-amber-800">{t('Run the following commands to fix permissions')}:</p>
                                    <code className="mt-3 block overflow-x-auto rounded-lg border border-amber-100 bg-white/80 px-4 py-3 font-mono text-xs leading-6 text-gray-800">
                                        chmod -R 755 storage/<br />
                                        chmod -R 755 bootstrap/cache/
                                    </code>
                                </aside>
                            )}
                        </div>

                        <footer className="flex flex-col-reverse gap-3 border-t border-gray-100 bg-gray-50/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-9">
                            <Link href={route('installer.requirements')} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981] focus-visible:ring-offset-2">
                                <ArrowLeft className="h-4 w-4" aria-hidden="true" />
                                {t('Back')}
                            </Link>
                            {allPassed ? (
                                <Link href={route('installer.environment')} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#10B981] px-5 py-2.5 text-sm font-bold text-[#052638] transition-colors hover:bg-[#059669] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981] focus-visible:ring-offset-2">
                                    {t('Continue')}
                                    <ArrowRight className="h-4 w-4" aria-hidden="true" />
                                </Link>
                            ) : (
                                <button disabled className="inline-flex min-h-11 cursor-not-allowed items-center justify-center gap-2 rounded-lg bg-gray-300 px-5 py-2.5 text-sm font-bold text-gray-600">
                                    {t('Fix Permissions First')}
                                </button>
                            )}
                        </footer>
                    </section>

                    <p className="mt-3 text-center text-xs font-medium text-gray-500">Your setup details stay on this server.</p>
                </div>
            </main>
        </>
    );
}
