import { useState, useEffect } from 'react';
import { useTranslation } from 'react-i18next';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Globe, Settings, Plus } from 'lucide-react';
import { usePage, router } from '@inertiajs/react';
import { CreateLanguageModal } from './create-language-modal';
import languagesData from '@/../lang/language.json';

interface Language {
    code: string;
    name: string;
    countryCode: string;
    enabled?: boolean;
    flag?: string;
}

const getCountryFlag = (countryCode: string): string => {
    const codePoints = countryCode
        .toUpperCase()
        .split('')
        .map(char => 127397 + char.charCodeAt(0));
    return String.fromCodePoint(...codePoints);
};



export function LanguageSwitcher() {
    const { i18n, t } = useTranslation();
    const { auth, defaultLanguages } = usePage().props as any;
    const [currentLanguage, setCurrentLanguage] = useState(auth?.lang || i18n.language || 'en');
    const [showCreateModal, setShowCreateModal] = useState(false);

    // Use defaultLanguages from props instead of static languagesData
    const languages: Language[] = (defaultLanguages || languagesData)
        .filter((lang: Language) => lang.enabled !== false)
        .map((lang: Language) => ({
            ...lang,
            flag: getCountryFlag(lang.countryCode)
        }));

    // Check if user is superadmin
    const isSuperAdmin = auth?.user?.roles?.some((role: any) =>
        role.name === 'superadmin' || role === 'superadmin'
    );


    const handleLanguageChange = (languageCode: string) => {
        if (languageCode === 'manage_languages') {
            router.get(route('languages.manage'), { lang: currentLanguage });
            return;
        }

        if (languageCode === 'create_language') {
            setShowCreateModal(true);
            return;
        }

        setCurrentLanguage(languageCode);
        i18n.changeLanguage(languageCode);

        router.post(route('languages.change'), { lang: languageCode });
    };

    const currentLang = languages.find((lang: Language) => lang.code === currentLanguage) || languages[0];

    return (
        <>
            <Select value={currentLanguage} onValueChange={handleLanguageChange}>
                <SelectTrigger className="h-9 w-auto gap-2 rounded-full border border-slate-200 bg-white px-3 font-sans text-slate-800 shadow-sm transition-colors hover:border-emerald-300 hover:bg-emerald-50/60 focus:ring-2 focus:ring-emerald-100 [&>svg]:h-3.5 [&>svg]:w-3.5 [&>svg]:text-slate-500">
                    <div className="flex items-center gap-2">
                        <Globe className="h-4 w-4 text-emerald-700" />
                        <span className="hidden text-xs font-medium text-slate-600 sm:inline-flex">{currentLang.code.toUpperCase()}</span>
                        <span className="text-sm font-medium text-slate-800">{currentLang.name}</span>
                    </div>
                </SelectTrigger>
                <SelectContent position="popper" align="end" viewportClassName="h-auto max-h-[min(70vh,560px)] w-full min-w-[220px]" className="z-[100] mt-1 max-h-[min(70vh,560px)] min-w-[220px] overflow-y-auto rounded-xl border border-slate-200 bg-white p-1.5 font-sans text-slate-800 shadow-[0_16px_40px_-18px_rgba(15,23,42,.35)]">
                    {languages.map((language: Language) => (
                        <SelectItem key={language.code} value={language.code} className="group min-h-10 rounded-lg py-2 pl-9 pr-3 text-[14px] font-normal leading-5 text-slate-800 transition-colors focus:bg-emerald-50 focus:text-emerald-950 data-[state=checked]:bg-emerald-50 data-[state=checked]:font-semibold data-[state=checked]:text-emerald-900">
                            <div className="flex min-w-0 items-center gap-2.5">
                                <span className="inline-flex h-5 min-w-8 items-center justify-center rounded-md bg-slate-100 px-1 text-[10px] font-semibold leading-none text-slate-600 group-focus:bg-emerald-100 group-focus:text-emerald-800">{language.code.toUpperCase()}</span>
                                <span className="truncate leading-5">{language.name}</span>
                            </div>
                        </SelectItem>
                    ))}
                    {isSuperAdmin && (
                        <>
                            <div className="border-t my-1" />
                            <SelectItem value="create_language">
                                <div className="flex items-center gap-2">
                                    <Plus className="h-4 w-4" />
                                    <span>{t('Create Language')}</span>
                                </div>
                            </SelectItem>
                            <SelectItem value="manage_languages">
                                <div className="flex items-center gap-2">
                                    <Settings className="h-4 w-4" />
                                    <span>{t('Manage Languages')}</span>
                                </div>
                            </SelectItem>
                        </>
                    )}
                </SelectContent>
            </Select>

            <CreateLanguageModal
                open={showCreateModal}
                onOpenChange={setShowCreateModal}
                onSuccess={() => setShowCreateModal(false)}
            />
        </>
    );
}
