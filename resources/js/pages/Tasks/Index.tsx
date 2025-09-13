import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '@/layouts/app-layout';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Input } from '@/components/ui/input';
import { Plus, Search, Filter } from 'lucide-react';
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

interface TasksIndexProps {
    tasks: {
        data: Task[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    users: User[];
    filters: {
        status?: string;
        assigned_to?: string;
    };
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Tasks',
        href: '/tasks',
    },
];

const statusColors = {
    'Pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    'In Progress': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
    'Completed': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
};

export default function TasksIndex({ tasks, users, filters }: TasksIndexProps) {
    const [searchTerm, setSearchTerm] = useState('');
    const [statusFilter, setStatusFilter] = useState(filters.status || 'all');
    const [assignedToFilter, setAssignedToFilter] = useState(filters.assigned_to || 'all');

    const handleFilter = () => {
        router.get('/tasks', {
            status: statusFilter === 'all' ? '' : statusFilter,
            assigned_to: assignedToFilter === 'all' ? '' : assignedToFilter,
        }, {
            preserveState: true,
            replace: true,
        });
    };

    const clearFilters = () => {
        setStatusFilter('all');
        setAssignedToFilter('all');
        router.get('/tasks', {}, {
            preserveState: true,
            replace: true,
        });
    };

    const filteredTasks = tasks.data.filter(task =>
        task.title.toLowerCase().includes(searchTerm.toLowerCase()) ||
        task.description.toLowerCase().includes(searchTerm.toLowerCase())
    );

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Tasks" />
            
            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold">My Tasks</h1>
                        <p className="text-muted-foreground">
                            Manage and track your assigned tasks
                        </p>
                    </div>
                    <Link href="/tasks/create">
                        <Button>
                            <Plus className="mr-2 h-4 w-4" />
                            Create Task
                        </Button>
                    </Link>
                </div>

                {/* Filters */}
                <Card>
                    <CardHeader>
                        <CardTitle className="flex items-center gap-2">
                            <Filter className="h-4 w-4" />
                            Filters
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="flex flex-col gap-4 md:flex-row">
                            <div className="flex-1">
                                <div className="relative">
                                    <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                                    <Input
                                        placeholder="Search tasks..."
                                        value={searchTerm}
                                        onChange={(e) => setSearchTerm(e.target.value)}
                                        className="pl-10"
                                    />
                                </div>
                            </div>
                            <Select value={statusFilter} onValueChange={setStatusFilter}>
                                <SelectTrigger className="w-full md:w-[180px]">
                                    <SelectValue placeholder="All Statuses" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">All Statuses</SelectItem>
                                    <SelectItem value="Pending">Pending</SelectItem>
                                    <SelectItem value="In Progress">In Progress</SelectItem>
                                    <SelectItem value="Completed">Completed</SelectItem>
                                </SelectContent>
                            </Select>
                            <Select value={assignedToFilter} onValueChange={setAssignedToFilter}>
                                <SelectTrigger className="w-full md:w-[180px]">
                                    <SelectValue placeholder="All Users" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">All Users</SelectItem>
                                    {users.map((user) => (
                                        <SelectItem key={user.id} value={user.id.toString()}>
                                            {user.name}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                            <div className="flex gap-2">
                                <Button onClick={handleFilter} variant="outline">
                                    Apply Filters
                                </Button>
                                <Button onClick={clearFilters} variant="ghost">
                                    Clear
                                </Button>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                {/* Tasks Grid */}
                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    {filteredTasks.map((task) => (
                        <Card key={task.id} className="hover:shadow-md transition-shadow">
                            <CardHeader>
                                <div className="flex items-start justify-between">
                                    <CardTitle className="text-lg">{task.title}</CardTitle>
                                    <Badge className={statusColors[task.status]}>
                                        {task.status}
                                    </Badge>
                                </div>
                                <CardDescription>
                                    Created by {task.creator.name}
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <p className="text-sm text-muted-foreground mb-4 line-clamp-3">
                                    {task.description}
                                </p>
                                <div className="flex items-center justify-between">
                                    <span className="text-xs text-muted-foreground">
                                        Assigned to: {task.assigned_user?.name || 'Unknown'}
                                    </span>
                                    <div className="flex gap-2">
                                        <Link href={`/tasks/${task.id}`}>
                                            <Button variant="outline" size="sm">
                                                View
                                            </Button>
                                        </Link>
                                        <Link href={`/tasks/${task.id}/edit`}>
                                            <Button variant="outline" size="sm">
                                                Edit
                                            </Button>
                                        </Link>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                {filteredTasks.length === 0 && (
                    <Card>
                        <CardContent className="flex flex-col items-center justify-center py-8">
                            <p className="text-muted-foreground text-center">
                                {searchTerm || statusFilter || assignedToFilter
                                    ? 'No tasks match your current filters.'
                                    : 'You have no assigned tasks yet.'}
                            </p>
                            {!searchTerm && !statusFilter && !assignedToFilter && (
                                <Link href="/tasks/create" className="mt-4">
                                    <Button>
                                        <Plus className="mr-2 h-4 w-4" />
                                        Create Your First Task
                                    </Button>
                                </Link>
                            )}
                        </CardContent>
                    </Card>
                )}

                {/* Pagination */}
                {tasks.last_page > 1 && (
                    <div className="flex items-center justify-center gap-2">
                        <Button
                            variant="outline"
                            disabled={tasks.current_page === 1}
                            onClick={() => router.get('/tasks', {
                                page: tasks.current_page - 1,
                                status: statusFilter === 'all' ? '' : statusFilter,
                                assigned_to: assignedToFilter === 'all' ? '' : assignedToFilter,
                            })}
                        >
                            Previous
                        </Button>
                        <span className="text-sm text-muted-foreground">
                            Page {tasks.current_page} of {tasks.last_page}
                        </span>
                        <Button
                            variant="outline"
                            disabled={tasks.current_page === tasks.last_page}
                            onClick={() => router.get('/tasks', {
                                page: tasks.current_page + 1,
                                status: statusFilter === 'all' ? '' : statusFilter,
                                assigned_to: assignedToFilter === 'all' ? '' : assignedToFilter,
                            })}
                        >
                            Next
                        </Button>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
