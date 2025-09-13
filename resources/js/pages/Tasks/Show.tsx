import { Head, Link, useForm, router } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { ArrowLeft, Edit, Calendar, User, Clock } from 'lucide-react';
import { type BreadcrumbItem } from '@/types';

interface User {
    id: number;
    name: string;
    email: string;
}

interface Task {
    id: number;
    title: string;
    description: string;
    status: 'Pending' | 'In Progress' | 'Completed';
    assigned_to: number;
    created_by: number;
    created_at: string;
    updated_at: string;
    assigned_user: User;
    creator: User;
}

interface TasksShowProps {
    task: Task;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tasks',
        href: '/tasks',
    },
    {
        title: 'View',
        href: '/tasks/view',
    },
];

const statusColors = {
    'Pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    'In Progress': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
    'Completed': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
};

export default function TasksShow({ task }: TasksShowProps) {
    const [processing, setProcessing] = useState(false);

    const handleStatusUpdate = (newStatus: 'Pending' | 'In Progress' | 'Completed') => {
        console.log('Updating task status to:', newStatus);
        console.log('Task ID:', task.id);
        
        setProcessing(true);
        
        // Try using router.patch directly
        router.patch(`/tasks/${task.id}`, {
            status: newStatus,
        }, {
            preserveScroll: true,
            onSuccess: (page) => {
                console.log('Status update successful!', page);
                setProcessing(false);
            },
            onError: (errors) => {
                console.error('Status update failed:', errors);
                setProcessing(false);
            },
            onFinish: () => {
                console.log('Status update request finished');
                setProcessing(false);
            }
        });
    };

    const getAvailableStatuses = () => {
        const allStatuses = ['Pending', 'In Progress', 'Completed'];
        return allStatuses.filter(status => status !== task.status);
    };

    const getStatusLabel = (status: string) => {
        switch (status) {
            case 'Pending':
                return 'Mark as Pending';
            case 'In Progress':
                return 'Mark as In Progress';
            case 'Completed':
                return 'Mark as Completed';
            default:
                return status;
        }
    };

    // Debug logging
    console.log('=== TASK DEBUG INFO ===');
    console.log('Task status:', task.status);
    console.log('Available statuses:', getAvailableStatuses());
    console.log('Processing:', processing);
    console.log('========================');

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Task: ${task.title}`} />
            
            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-4">
                        <Link href="/tasks">
                            <Button variant="outline" size="sm">
                                <ArrowLeft className="mr-2 h-4 w-4" />
                                Back to Tasks
                            </Button>
                        </Link>
                        <div>
                            <h1 className="text-2xl font-bold">{task.title}</h1>
                            <p className="text-muted-foreground">
                                Task details and information
                            </p>
                        </div>
                    </div>
                    <div className="flex gap-2">
                        <Link href={`/tasks/${task.id}/edit`}>
                            <Button>
                                <Edit className="mr-2 h-4 w-4" />
                                Edit Task
                            </Button>
                        </Link>
                    </div>
                </div>

                <div className="grid gap-6 lg:grid-cols-3">
                    {/* Main Content */}
                    <div className="lg:col-span-2 space-y-6">
                        {/* Task Details */}
                        <Card>
                            <CardHeader>
                                <div className="flex items-start justify-between">
                                    <div>
                                        <CardTitle className="text-xl">{task.title}</CardTitle>
                                        <CardDescription>
                                            Created by {task.creator?.name || 'Unknown'}
                                        </CardDescription>
                                    </div>
                                    <Badge className={statusColors[task.status]}>
                                        {task.status}
                                    </Badge>
                                </div>
                            </CardHeader>
                            <CardContent>
                                <div className="prose max-w-none">
                                    <p className="text-muted-foreground whitespace-pre-wrap">
                                        {task.description}
                                    </p>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Status Actions */}
                        {task.status !== 'Completed' && (
                            <Card>
                                <CardHeader>
                                    <CardTitle>Task Actions</CardTitle>
                                    <CardDescription>
                                        Update the status of this task
                                    </CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <div className="space-y-4">
                                        <div>
                                            <label className="text-sm font-medium text-muted-foreground mb-2 block">
                                                Update Status
                                            </label>
                                            <Select
                                                onValueChange={(newStatus) => {
                                                    console.log('=== STATUS SELECTED ===');
                                                    console.log('Selected status:', newStatus);
                                                    console.log('Current status:', task.status);
                                                    console.log('Task ID:', task.id);
                                                    console.log('Processing:', processing);
                                                    console.log('========================');
                                                    
                                                    if (newStatus && newStatus !== task.status) {
                                                        console.log('Calling handleStatusUpdate with:', newStatus);
                                                        handleStatusUpdate(newStatus as 'Pending' | 'In Progress' | 'Completed');
                                                    }
                                                }}
                                                disabled={processing}
                                            >
                                                <SelectTrigger className="w-full">
                                                    <SelectValue placeholder="Select new status..." />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    {getAvailableStatuses().map((status) => (
                                                        <SelectItem key={status} value={status}>
                                                            {getStatusLabel(status)}
                                                        </SelectItem>
                                                    ))}
                                                </SelectContent>
                                            </Select>
                                        </div>
                                        
                                        {processing && (
                                            <div className="text-sm text-muted-foreground text-center">
                                                Updating status...
                                            </div>
                                        )}
                                    </div>
                                </CardContent>
                            </Card>
                        )}
                    </div>

                    {/* Sidebar */}
                    <div className="space-y-6">
                        {/* Task Information */}
                        <Card>
                            <CardHeader>
                                <CardTitle>Task Information</CardTitle>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                <div className="flex items-center gap-3">
                                    <User className="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p className="text-sm font-medium">Assigned to</p>
                                        <p className="text-sm text-muted-foreground">
                                            {task.assigned_user?.name || 'Unknown'}
                                        </p>
                                    </div>
                                </div>
                                
                                <div className="flex items-center gap-3">
                                    <User className="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p className="text-sm font-medium">Created by</p>
                                        <p className="text-sm text-muted-foreground">
                                            {task.creator?.name || 'Unknown'}
                                        </p>
                                    </div>
                                </div>

                                <div className="flex items-center gap-3">
                                    <Calendar className="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p className="text-sm font-medium">Created</p>
                                        <p className="text-sm text-muted-foreground">
                                            {new Date(task.created_at).toLocaleDateString('en-US', {
                                                year: 'numeric',
                                                month: 'long',
                                                day: 'numeric',
                                                hour: '2-digit',
                                                minute: '2-digit',
                                            })}
                                        </p>
                                    </div>
                                </div>

                                <div className="flex items-center gap-3">
                                    <Clock className="h-4 w-4 text-muted-foreground" />
                                    <div>
                                        <p className="text-sm font-medium">Last updated</p>
                                        <p className="text-sm text-muted-foreground">
                                            {new Date(task.updated_at).toLocaleDateString('en-US', {
                                                year: 'numeric',
                                                month: 'long',
                                                day: 'numeric',
                                                hour: '2-digit',
                                                minute: '2-digit',
                                            })}
                                        </p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Quick Actions */}
                        <Card>
                            <CardHeader>
                                <CardTitle>Quick Actions</CardTitle>
                            </CardHeader>
                            <CardContent className="space-y-2">
                                <Link href={`/tasks/${task.id}/edit`} className="block">
                                    <Button variant="outline" className="w-full justify-start">
                                        <Edit className="mr-2 h-4 w-4" />
                                        Edit Task
                                    </Button>
                                </Link>
                                <Link href="/tasks" className="block">
                                    <Button variant="outline" className="w-full justify-start">
                                        <ArrowLeft className="mr-2 h-4 w-4" />
                                        Back to Tasks
                                    </Button>
                                </Link>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
