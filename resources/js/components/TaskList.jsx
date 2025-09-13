import React, { useState, useEffect } from 'react';
import axios from 'axios';

const TaskList = () => {
    const [tasks, setTasks] = useState([]);
    const [loading, setLoading] = useState(true);
    const [filter, setFilter] = useState({ status: '', assigned_to: '' });

    useEffect(() => {
        fetchTasks();
    }, [filter]);

    const fetchTasks = async () => {
        try {
            const response = await axios.get('/api/tasks', { params: filter });
            setTasks(response.data.data);
            setLoading(false);
        } catch (error) {
            console.error('Error fetching tasks:', error);
            setLoading(false);
        }
    };

    const updateTaskStatus = async (taskId, newStatus) => {
        try {
            await axios.put(`/api/tasks/${taskId}`, { status: newStatus });
            fetchTasks(); // Refresh the list
        } catch (error) {
            console.error('Error updating task:', error);
        }
    };

    if (loading) return <div>Loading...</div>;

    return (
        <div className="task-list">
            <div className="filters mb-3">
                <select
                    value={filter.status}
                    onChange={(e) => setFilter({...filter, status: e.target.value})}
                    className="form-control d-inline-block w-auto mr-2"
                >
                    <option value="">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

            <div className="row">
                {tasks.map(task => (
                    <div key={task.id} className="col-md-4 mb-3">
                        <div className="card">
                            <div className="card-body">
                                <h5 className="card-title">{task.title}</h5>
                                <p className="card-text">{task.description}</p>
                                <p className="text-muted">Assigned to: {task.assigned_user.name}</p>
                                <div className="d-flex justify-content-between align-items-center">
                                    <span className={`badge badge-${task.status === 'Completed' ? 'success' : task.status === 'In Progress' ? 'warning' : 'secondary'}`}>
                                        {task.status}
                                    </span>
                                    <div className="btn-group">
                                        {task.status !== 'Completed' && (
                                            <button
                                                className="btn btn-sm btn-primary"
                                                onClick={() => updateTaskStatus(task.id, task.status === 'Pending' ? 'In Progress' : 'Completed')}
                                            >
                                                {task.status === 'Pending' ? 'Start' : 'Complete'}
                                            </button>
                                        )}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
};

export default TaskList;
