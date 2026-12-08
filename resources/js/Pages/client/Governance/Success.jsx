import React from "react";
import { Head, Link, usePage } from "@inertiajs/react";

export default function Success({ email }) {
    const { flash } = usePage().props;

    return (
        <>
            <Head title="Registration submitted" />
            <div className="min-h-screen flex items-center justify-center bg-gray-50 px-4">
                <div className="bg-white shadow-sm rounded-2xl p-10 max-w-lg text-center">
                    <div className="text-5xl mb-5">📩</div>
                    <h1 className="text-2xl font-bold text-[#174f4b]">
                        Registration submitted! / Inscription envoyée !
                    </h1>

                    {flash?.success && (
                        <div className="mt-5 bg-green-50 border border-green-200 text-green-800 p-3 rounded-lg text-sm">
                            {flash.success}
                        </div>
                    )}
                    {flash?.error && (
                        <div className="mt-5 bg-red-50 border border-red-200 text-red-700 p-3 rounded-lg text-sm">
                            {flash.error}
                        </div>
                    )}

                    <p className="text-gray-600 mt-4">
                        Un e-mail de confirmation a été envoyé à <strong>{email}</strong>.
                    </p>
                    <p className="text-gray-500 mt-2 text-sm">
                        A confirmation email has been sent. Please click the link inside to
                        validate your registration and publish your profile.
                    </p>

                    <Link href="/" className="inline-block mt-7 bg-[#174f4b] text-white px-6 py-3 rounded-lg">
                        Back to website
                    </Link>
                </div>
            </div>
        </>
    );
}