import { Head, Link } from '@inertiajs/react';
import { useTranslation } from 'react-i18next';
import { ArrowRight, Building2, Check, KeyRound, ShieldCheck, Sparkles, TriangleAlert, UserRoundCog } from 'lucide-react';

interface Props {
    credentials: {
        admin: { email: string; password: string };
        company: { email: string; password: string };
    };
}

export default function Final({ credentials }: Props) {
    const { t } = useTranslation();

    return (
        <>
            <Head title={t('Installation Complete')} />
            <main className="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#f4f7f5] px-4 py-8 text-[#052638] sm:px-6">
                <div className="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                    <span className="installer-confetti absolute left-[18%] top-[15%] h-2.5 w-2.5 rounded-sm bg-[#10B981]" style={{ animationDelay: '.05s' }} />
                    <span className="installer-confetti absolute left-[27%] top-[24%] h-2 w-2 rounded-full bg-[#F59E0B]" style={{ animationDelay: '.22s' }} />
                    <span className="installer-confetti absolute left-[39%] top-[12%] h-3 w-2 rounded-sm bg-[#34D399]" style={{ animationDelay: '.12s' }} />
                    <span className="installer-confetti absolute right-[39%] top-[18%] h-2.5 w-2.5 rounded-full bg-[#059669]" style={{ animationDelay: '.3s' }} />
                    <span className="installer-confetti absolute right-[27%] top-[13%] h-3 w-2 rounded-sm bg-[#F59E0B]" style={{ animationDelay: '.18s' }} />
                    <span className="installer-confetti absolute right-[18%] top-[25%] h-2 w-2 rounded-full bg-[#6EE7B7]" style={{ animationDelay: '.38s' }} />
                </div>

                <div className="relative z-10 w-full max-w-2xl">
                    <header className="mb-5 flex justify-center">
                        <img src="/erpzen-logo.png" alt="ERPZEN" className="h-10 w-[190px] object-contain" />
                    </header>

                    <section className="overflow-hidden rounded-2xl border border-gray-200/80 bg-white shadow-[0_24px_70px_-38px_rgba(5,38,56,0.28)]">
                        <div className="px-6 pb-6 pt-8 text-center sm:px-10 sm:pb-8 sm:pt-10">
                            <div className="relative mx-auto mb-5 flex h-16 w-16 items-center justify-center">
                                <span className="absolute inset-0 rounded-full bg-[#D1FAE5]" />
                                <span className="installer-success-pop relative flex h-14 w-14 items-center justify-center rounded-full bg-[#10B981] text-[#052638] shadow-lg shadow-emerald-200/70">
                                    <Check className="h-7 w-7" strokeWidth={2.5} aria-hidden="true" />
                                </span>
                                <Sparkles className="absolute -right-3 -top-1 h-5 w-5 text-[#059669]" aria-hidden="true" />
                            </div>
                            <p className="text-xs font-bold uppercase tracking-[0.16em] text-[#059669]">ErpZen is ready</p>
                            <h1 className="mt-2 text-2xl font-bold tracking-tight text-[#052638] sm:text-3xl">{t('Installation Complete!')}</h1>
                            <p className="mx-auto mt-2 max-w-md text-sm font-medium leading-6 text-gray-600">{t('Your application has been successfully installed and configured.')}</p>
                        </div>

                        <div className="space-y-4 px-6 pb-6 sm:px-10 sm:pb-8">
                            <section className="rounded-xl border border-emerald-100 bg-[#F7FCF9] p-4 sm:p-5" aria-labelledby="credentials-title">
                                <div className="mb-4 flex items-center gap-2.5">
                                    <span className="flex h-9 w-9 items-center justify-center rounded-lg bg-[#D1FAE5] text-[#047857]">
                                        <KeyRound className="h-4 w-4" aria-hidden="true" />
                                    </span>
                                    <div>
                                        <h2 id="credentials-title" className="text-sm font-bold text-[#052638]">{t('Default Login Credentials')}</h2>
                                        <p className="mt-0.5 text-xs font-medium text-gray-600">Use either account to sign in.</p>
                                    </div>
                                </div>
                                <div className="grid gap-3 sm:grid-cols-2">
                                    <CredentialCard title={t('Admin Account')} icon={<UserRoundCog className="h-4 w-4" aria-hidden="true" />} email={credentials.admin.email} password={credentials.admin.password} />
                                    <CredentialCard title={t('Company Account')} icon={<Building2 className="h-4 w-4" aria-hidden="true" />} email={credentials.company.email} password={credentials.company.password} />
                                </div>
                            </section>

                            <aside className="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3.5">
                                <TriangleAlert className="mt-0.5 h-4 w-4 shrink-0 text-amber-800" aria-hidden="true" />
                                <div>
                                    <h2 className="text-sm font-bold text-amber-900">{t('Important Security Note')}</h2>
                                    <p className="mt-1 text-xs font-medium leading-5 text-amber-900">{t('Please change the default passwords after login and delete the installer files from your server.')}</p>
                                </div>
                            </aside>

                            <div className="flex items-center justify-center gap-2 pt-1 text-xs font-semibold text-gray-500">
                                <ShieldCheck className="h-4 w-4 text-[#059669]" aria-hidden="true" />
                                Installation completed successfully
                            </div>

                            <Link href={route('dashboard')} className="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-lg bg-[#10B981] px-5 py-3 text-sm font-bold text-[#052638] transition-colors hover:bg-[#059669] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981] focus-visible:ring-offset-2">
                                {t('Go to Dashboard')}
                                <ArrowRight className="h-4 w-4" aria-hidden="true" />
                            </Link>
                        </div>
                    </section>
                    <p className="mt-4 text-center text-xs font-medium text-gray-500">By Waasi Technologies Group</p>
                </div>
            </main>
        </>
    );
}

function CredentialCard({ title, icon, email, password }: { title: string; icon: React.ReactNode; email: string; password: string }) {
    const { t } = useTranslation();

    return (
        <div className="rounded-lg border border-gray-200 bg-white p-3.5">
            <div className="mb-2 flex items-center gap-2 text-sm font-bold text-gray-800">
                <span className="text-[#059669]">{icon}</span>
                {title}
            </div>
            <dl className="space-y-1.5 text-xs">
                <div className="flex flex-wrap gap-x-1">
                    <dt className="font-semibold text-gray-500">{t('Email')}:</dt>
                    <dd className="break-all font-medium text-gray-800">{email}</dd>
                </div>
                <div className="flex gap-1">
                    <dt className="font-semibold text-gray-500">{t('Password')}:</dt>
                    <dd className="font-semibold text-gray-800">{password}</dd>
                </div>
            </dl>
        </div>
    );
}
