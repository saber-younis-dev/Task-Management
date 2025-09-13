import AuthenticatedSessionController from '@/actions/App/Http/Controllers/Auth/AuthenticatedSessionController';
import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/auth-layout';
import { register } from '@/routes';
import { request } from '@/routes/password';
import { Form, Head } from '@inertiajs/react';
import { LoaderCircle, User, Shield, Users } from 'lucide-react';

interface LoginProps {
    status?: string;
    canResetPassword: boolean;
}

export default function Login({ status, canResetPassword }: LoginProps) {
    const fillCredentials = (email: string, password: string) => {
        const emailInput = document.getElementById('email') as HTMLInputElement;
        const passwordInput = document.getElementById('password') as HTMLInputElement;

        if (emailInput && passwordInput) {
            emailInput.value = email;
            passwordInput.value = password;

            // Trigger change events for form handling
            emailInput.dispatchEvent(new Event('input', { bubbles: true }));
            passwordInput.dispatchEvent(new Event('input', { bubbles: true }));
        }
    };

    return (
        <AuthLayout title="Log in to your account" description="Enter your email and password below to log in">
            <Head title="Log in" />

            {status && (
                <div className="mb-4 text-sm font-medium text-green-600">
                    {status}
                </div>
            )}

            {/* Demo Accounts Section */}
            <div className="mb-6 rounded-lg border bg-blue-50 p-4 dark:bg-blue-950/20">
                <h3 className="mb-3 flex items-center text-sm font-semibold text-blue-900 dark:text-blue-100">
                    <Users className="mr-2 h-4 w-4" />
                    Demo Accounts Available
                </h3>
                <div className="space-y-2 text-xs">
                    <div className="flex items-center justify-between rounded bg-white/50 px-3 py-2 dark:bg-gray-800/50">
                        <div className="flex items-center">
                            <Shield className="mr-2 h-3 w-3 text-red-600" />
                            <span className="font-medium">Admin:</span>
                            <span className="ml-1">admin@example.com</span>
                        </div>
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            className="h-6 px-2 text-xs"
                            onClick={() => fillCredentials('admin@example.com', 'password')}
                        >
                            Use
                        </Button>
                    </div>
                    <div className="flex items-center justify-between rounded bg-white/50 px-3 py-2 dark:bg-gray-800/50">
                        <div className="flex items-center">
                            <User className="mr-2 h-3 w-3 text-green-600" />
                            <span className="font-medium">User:</span>
                            <span className="ml-1">user@example.com</span>
                        </div>
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            className="h-6 px-2 text-xs"
                            onClick={() => fillCredentials('user@example.com', 'password')}
                        >
                            Use
                        </Button>
                    </div>
                </div>
                <p className="mt-2 text-xs text-blue-700 dark:text-blue-300">
                    Password for all demo accounts: <strong>password</strong>
                </p>
            </div>

            <Form {...AuthenticatedSessionController.store.form()} resetOnSuccess={['password']} className="flex flex-col gap-6">
                {({ processing, errors }) => (
                    <>
                        <div className="grid gap-6">
                            <div className="grid gap-2">
                                <Label htmlFor="email">Email address</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    name="email"
                                    required
                                    autoFocus
                                    tabIndex={1}
                                    autoComplete="email"
                                    placeholder="email@example.com"
                                />
                                <InputError message={errors.email} />
                            </div>

                            <div className="grid gap-2">
                                <div className="flex items-center">
                                    <Label htmlFor="password">Password</Label>
                                    {canResetPassword && (
                                        <TextLink href={request()} className="ml-auto text-sm" tabIndex={5}>
                                            Forgot password?
                                        </TextLink>
                                    )}
                                </div>
                                <Input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    tabIndex={2}
                                    autoComplete="current-password"
                                    placeholder="Enter your password"
                                />
                                <InputError message={errors.password} />
                            </div>

                            <div className="flex items-center space-x-2">
                                <Checkbox id="remember" name="remember" tabIndex={3} />
                                <Label htmlFor="remember" className="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                                    Remember me
                                </Label>
                            </div>
                        </div>

                        <Button type="submit" disabled={processing} tabIndex={4} className="w-full">
                            {processing && <LoaderCircle className="mr-2 h-4 w-4 animate-spin" />}
                            Log in
                        </Button>

                        <div className="text-center text-sm">
                            Don't have an account?{' '}
                            <TextLink href={register()} tabIndex={6}>
                                Sign up
                            </TextLink>
                        </div>
                    </>
                )}
            </Form>
        </AuthLayout>
    );
}
