import "@inertiajs/core";

declare module "@inertiajs/core" {
    export interface InertiaConfig {
        sharedPageProps: {
            flash: {
                success?: string;
                error?: string;
            };
            user: {
                id: number;
                name: string;
                email: string;
            };
        };
    }
}
