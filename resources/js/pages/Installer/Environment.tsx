import { Head, Link, useForm } from '@inertiajs/react';
import { FormEventHandler } from 'react';
import { Label } from '@/components/ui/label';
import { Input } from '@/components/ui/input';
import { InputError } from '@/components/ui/input-error';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { useTranslation } from 'react-i18next';
import { ArrowLeft, ArrowRight, Check, Database, LoaderCircle, Settings2 } from 'lucide-react';

const steps = ['Welcome', 'Requirements', 'Permissions', 'Environment', 'Database'];

export default function Environment({ timezones }: { timezones: string[] }) {
    const { t } = useTranslation();
    const { data, setData, post, processing, errors } = useForm({
        app_name: 'ERPZen SaaS',
        app_url: window.location.origin,
        app_timezone: 'UTC',
        db_connection: 'mysql',
        db_host: '127.0.0.1',
        db_port: '3306',
        db_database: '',
        db_username: '',
        db_password: '',
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('installer.environment.store'), {
            forceFormData: true,
        });
    };

    return (
        <>
            <Head title={t('Installation - Environment')} />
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
                                const complete = index < 3;
                                const current = index === 3;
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
                                    <Settings2 className="h-5 w-5" aria-hidden="true" />
                                </span>
                                <div>
                                    <p className="text-xs font-bold uppercase tracking-[0.14em] text-[#059669]">Step 04 <span className="mx-1 text-gray-300">/</span> 05</p>
                                    <h1 className="mt-1 text-2xl font-bold tracking-tight text-[#052638] sm:text-3xl">{t('Environment Configuration')}</h1>
                                    <p className="mt-1.5 text-sm font-medium leading-6 text-gray-600">Set up your application details and database connection.</p>
                                </div>
                            </div>
                        </div>

                        <form onSubmit={submit}>
                            <div className="space-y-6 px-6 py-5 sm:px-9 sm:py-6">
                                {Object.keys(errors).length > 0 && (
                                    <div role="alert" className="rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                                        <h2 className="text-sm font-bold text-red-800">{t('Validation Errors')}</h2>
                                        <div className="mt-1 grid gap-x-4 text-xs font-medium text-red-700 sm:grid-cols-2">
                                            {Object.entries(errors).map(([key, message]) => (
                                                <p key={key}><strong>{key}:</strong> {Array.isArray(message) ? message[0] : message}</p>
                                            ))}
                                        </div>
                                    </div>
                                )}

                                <section aria-labelledby="application-settings-title">
                                    <div className="mb-3 flex items-center gap-2">
                                        <Settings2 className="h-4 w-4 text-[#059669]" aria-hidden="true" />
                                        <h2 id="application-settings-title" className="text-sm font-bold text-gray-800">Application settings</h2>
                                    </div>
                                    <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                                        <div className="space-y-1.5">
                                            <Label htmlFor="app_name" className="text-xs font-semibold text-gray-700">{t('Application Name')}</Label>
                                            <Input id="app_name" type="text" value={data.app_name} onChange={(e) => setData('app_name', e.target.value)} className="h-10" required />
                                            <InputError message={errors.app_name} />
                                        </div>
                                        <div className="space-y-1.5">
                                            <Label htmlFor="app_url" className="text-xs font-semibold text-gray-700">{t('Application URL')}</Label>
                                            <Input id="app_url" type="url" value={data.app_url} onChange={(e) => setData('app_url', e.target.value)} className="h-10" required />
                                            <InputError message={errors.app_url} />
                                        </div>
                                        <div className="space-y-1.5">
                                            <Label htmlFor="app_timezone" className="text-xs font-semibold text-gray-700">{t('Timezone')}</Label>
                                            <Select value={data.app_timezone} onValueChange={(value) => setData('app_timezone', value)}>
                                                <SelectTrigger id="app_timezone" className="h-10"><SelectValue placeholder={t('Select timezone')} /></SelectTrigger>
                                                <SelectContent searchable>
                                                    {timezones.map((tz) => <SelectItem key={tz} value={tz}>{tz}</SelectItem>)}
                                                </SelectContent>
                                            </Select>
                                            <InputError message={errors.app_timezone} />
                                        </div>
                                    </div>
                                </section>

                                <section aria-labelledby="database-settings-title">
                                    <div className="mb-3 flex items-center gap-2 border-t border-gray-100 pt-5">
                                        <Database className="h-4 w-4 text-[#059669]" aria-hidden="true" />
                                        <h2 id="database-settings-title" className="text-sm font-bold text-gray-800">Database connection</h2>
                                    </div>
                                    <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                                        <div className="space-y-1.5">
                                            <Label htmlFor="db_connection" className="text-xs font-semibold text-gray-700">{t('Database Connection')}</Label>
                                            <Select value={data.db_connection} onValueChange={(value) => setData('db_connection', value)}>
                                                <SelectTrigger id="db_connection" className="h-10"><SelectValue /></SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem value="mysql">MySQL</SelectItem>
                                                    <SelectItem value="pgsql">PostgreSQL</SelectItem>
                                                    <SelectItem value="sqlite">SQLite</SelectItem>
                                                </SelectContent>
                                            </Select>
                                        </div>
                                        {data.db_connection !== 'sqlite' && (
                                            <>
                                                <div className="space-y-1.5">
                                                    <Label htmlFor="db_host" className="text-xs font-semibold text-gray-700">{t('Database Host')}</Label>
                                                    <Input id="db_host" type="text" value={data.db_host} onChange={(e) => setData('db_host', e.target.value)} className="h-10" required />
                                                    <InputError message={errors.db_host} />
                                                </div>
                                                <div className="space-y-1.5">
                                                    <Label htmlFor="db_port" className="text-xs font-semibold text-gray-700">{t('Database Port')}</Label>
                                                    <Input id="db_port" type="number" value={data.db_port} onChange={(e) => setData('db_port', e.target.value)} className="h-10" required />
                                                    <InputError message={errors.db_port} />
                                                </div>
                                            </>
                                        )}
                                        <div className="space-y-1.5">
                                            <Label htmlFor="db_database" className="text-xs font-semibold text-gray-700">{t('Database Name')}</Label>
                                            <Input id="db_database" type="text" value={data.db_database} onChange={(e) => setData('db_database', e.target.value)} className="h-10" required />
                                            <InputError message={errors.db_database} />
                                        </div>
                                        {data.db_connection !== 'sqlite' && (
                                            <>
                                                <div className="space-y-1.5">
                                                    <Label htmlFor="db_username" className="text-xs font-semibold text-gray-700">{t('Database Username')}</Label>
                                                    <Input id="db_username" type="text" value={data.db_username} onChange={(e) => setData('db_username', e.target.value)} className="h-10" required />
                                                    <InputError message={errors.db_username} />
                                                </div>
                                                <div className="space-y-1.5">
                                                    <Label htmlFor="db_password" className="text-xs font-semibold text-gray-700">{t('Database Password')}</Label>
                                                    <Input id="db_password" type="password" value={data.db_password} onChange={(e) => setData('db_password', e.target.value)} className="h-10" />
                                                </div>
                                            </>
                                        )}
                                    </div>
                                </section>
                            </div>

                            <footer className="flex flex-col-reverse gap-3 border-t border-gray-100 bg-gray-50/70 px-6 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-9">
                                <Link href={route('installer.permissions')} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981] focus-visible:ring-offset-2">
                                    <ArrowLeft className="h-4 w-4" aria-hidden="true" />
                                    {t('Back')}
                                </Link>
                                <button type="submit" disabled={processing} className="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#10B981] px-5 py-2.5 text-sm font-bold text-[#052638] transition-colors hover:bg-[#059669] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981] focus-visible:ring-offset-2 disabled:cursor-wait disabled:opacity-60">
                                    {processing ? <><LoaderCircle className="h-4 w-4 animate-spin" aria-hidden="true" />{t('Saving...')}</> : <>{t('Continue')}<ArrowRight className="h-4 w-4" aria-hidden="true" /></>}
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
