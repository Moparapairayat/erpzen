import { Head, Link } from '@inertiajs/react';
import { useTranslation } from 'react-i18next';
import { ArrowRight } from 'lucide-react';

export default function Welcome() {
    const { t } = useTranslation();

    return (
        <>
            <Head title={t('Installation - Welcome')} />
            <main className="flex min-h-screen items-center justify-center bg-[#f5f5f4] px-4 py-8 text-gray-900 sm:px-6 lg:px-8">
                <div className="grid w-full max-w-6xl overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-[0_12px_40px_-30px_rgba(17,24,39,0.28)] lg:min-h-[620px] lg:grid-cols-[0.92fr_1.08fr]">
                    <section className="flex flex-col justify-between px-7 py-10 sm:px-12 sm:py-12 lg:px-14">
                        <div>
                            <div className="mb-14 flex items-center gap-3">
                                <img src="/erpzen-logo.png" alt="ERPZEN" className="h-9 w-[148px] object-contain object-left" />
                                <span className="h-6 border-l border-gray-200" aria-hidden="true" />
                                <span className="text-sm font-medium text-gray-700">Installation</span>
                            </div>

                            <div className="max-w-md">
                            <h1 className="text-3xl font-bold leading-tight tracking-tight text-[#052638] sm:text-4xl">
                                {t('Welcome to Installation')}
                            </h1>
                            <p className="mt-3 text-sm font-medium leading-6 text-gray-700 sm:text-base sm:leading-7">
                                {t('This installer will guide you through the setup process for your application.')}
                            </p>

                            <Link
                                href={route('installer.requirements')}
                                className="mt-7 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#10B981] px-5 py-2.5 text-sm font-semibold text-[#052638] transition-colors hover:bg-[#059669] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981] focus-visible:ring-offset-2"
                            >
                                {t('Start Installation')}
                                <ArrowRight className="h-4 w-4" aria-hidden="true" />
                            </Link>

                            <p className="mt-7 text-xs font-medium leading-5 text-gray-600">
                                Server requirements <span className="mx-1 text-gray-400">·</span>
                                Permissions <span className="mx-1 text-gray-400">·</span>
                                Environment <span className="mx-1 text-gray-400">·</span>
                                Database
                            </p>
                            </div>
                        </div>

                        <footer className="mt-12 border-t border-gray-100 pt-4" aria-label="Project attribution">
                            <p className="text-[10px] font-semibold uppercase tracking-[0.16em] text-gray-500">Open-source project</p>
                            <p className="mt-1 text-sm font-medium text-gray-700">
                                By <span className="font-semibold tracking-wide text-[#052638]">Waasi Technologies Group</span>
                            </p>
                        </footer>
                    </section>

                    <section className="p-3 pt-0 sm:p-5 sm:pt-0 lg:py-5 lg:pr-5 lg:pl-0">
                        <div className="flex h-full min-h-[390px] flex-col overflow-hidden rounded-xl bg-[#faf9f8] sm:min-h-[460px] lg:min-h-[580px]">
                            <div className="px-5 pt-7 text-center sm:px-8 sm:pt-9">
                                <h2 className="mx-auto max-w-md text-xl font-bold leading-snug tracking-tight text-[#052638] sm:text-2xl">
                                    A clearer view of your business.
                                </h2>
                                <p className="mx-auto mt-2 max-w-sm text-sm font-medium leading-6 text-gray-700">
                                    Manage your operations, finances and teams—all in one place.
                                </p>
                            </div>
                            <img
                                src="/installer-dashboard-reference.png"
                                alt="HRM dashboard showing employee summaries, working formats, project employment, requests and recruitment progress"
                                className="mt-3 min-h-0 w-full flex-1 object-contain object-bottom"
                            />
                        </div>
                    </section>
                </div>
            </main>
        </>
    );
}
