import React, { useState } from 'react';
import { api } from './api';
import { LoadState, Notice, shortDate, shiftDate, useAction, useResource } from './fitpilot';

const days = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
const types = { steps: 'Pasos', sport: 'Deporte', weight: 'Peso' };
const labels = { completed: 'Completada', skipped: 'Omitida', easy: 'Fácil', normal: 'Moderada', hard: 'Difícil' };
const options = {
    goal: { consistency: 'Moverme con constancia', strength: 'Desarrollar fuerza', mobility: 'Mejorar movilidad' },
    experience: { beginner: 'Inicial', intermediate: 'Intermedia' },
    activity: { light: 'Ligera', moderate: 'Moderada', active: 'Alta' },
    equipment: { none: 'Sin equipo', dumbbells: 'Mancuernas' },
    start: { home: 'Inicio', activity: 'Actividad', plan: 'Entrenamiento' },
};

function Select({ name, label, choices, value, onChange }) {
    return <label>{label}<select name={name} value={value} onChange={onChange}>
        {Object.entries(choices).map(([id, text]) => <option key={id} value={id}>{text}</option>)}
    </select></label>;
}

function Days({ value, onChange, title = 'Días disponibles' }) {
    return <fieldset><legend>{title}</legend><div className="day-choices">
        {days.map((day, index) => <label key={day} className="day-choice">
            <input type="checkbox" checked={value.includes(index + 1)} onChange={event =>
                onChange(event.target.checked ? [...value, index + 1] : value.filter(item => item !== index + 1))
            } /><span>{day.slice(0, 3)}</span>
        </label>)}
    </div></fieldset>;
}

export function Profile({ user, update, refresh }) {
    const initial = {
        goal: 'consistency', experience: 'beginner', activity: 'light', days: [], minutes: 25, equipment: 'none',
        location: user.profile ? 'home' : '',
        risk: false, comparable: false, timezone: 'America/Mexico_City', start: 'home', tips: true,
        age: '', height: '', weight: '', coefficient: '',
    };
    const [form, setForm] = useState({ ...initial, ...user.profile });
    const action = useAction();
    const set = (key, value) => setForm(current => ({ ...current, [key]: value }));
    function submit(event) {
        event.preventDefault();
        action.run(async () => {
            const data = await api('profile', 'PUT', form);
            update({ profile: data.profile });
            refresh();
            return 'Perfil guardado. Puedes revisar tu disponibilidad en Plan.';
        });
    }
    return <form className="stack" onSubmit={submit}>
        <section className="card stack">
            <h2>Objetivos y disponibilidad</h2>
            <fieldset>
                <legend>¿Tienes membresía de gimnasio?</legend>
                <div className="location-choices">
                    <label className="permission"><input type="radio" name="location" value="home" checked={form.location === 'home'} onChange={event => set('location', event.target.value)} required />
                        <span><strong>No, entreno en casa</strong><small>Ejercicios con tu propio peso o con mancuernas.</small></span></label>
                    <label className="permission"><input type="radio" name="location" value="gym" checked={form.location === 'gym'} onChange={event => set('location', event.target.value)} required />
                        <span><strong>Sí, entreno en gimnasio</strong><small>Rutinas con máquinas, poleas y pesas.</small></span></label>
                </div>
            </fieldset>
            <div className="grid-form">
                {Object.entries({ goal: 'Objetivo', experience: 'Experiencia', activity: 'Actividad habitual' }).map(([name, label]) =>
                    <Select key={name} name={name} label={label} choices={options[name]} value={form[name]} onChange={event => set(name, event.target.value)} />)}
                {form.location === 'home' && <Select name="equipment" label="Equipo en casa" choices={options.equipment} value={form.equipment} onChange={event => set('equipment', event.target.value)} />}
                <label>Minutos por sesión<input type="number" min="10" max="90" value={form.minutes} onChange={event => set('minutes', event.target.value)} required /></label>
            </div>
            <Days value={form.days} onChange={value => set('days', value)} />
            <label className="check"><input type="checkbox" checked={form.risk} onChange={event => set('risk', event.target.checked)} /> Pausar personalización por lesión, embarazo u otra condición de salud</label>
        </section>
        <section className="card stack">
            <h2>Datos voluntarios para Calorías</h2>
            <div className="grid-form">
                {Object.entries({ age: ['Edad en años', 18, 100, 1], height: ['Estatura en cm', 120, 230, 'any'], weight: ['Peso de referencia en kg', 35, 300, 'any'] }).map(([name, [label, min, max, step]]) =>
                    <label key={name}>{label}<input type="number" min={min} max={max} step={step} value={form[name] ?? ''} onChange={event => set(name, event.target.value)} /></label>)}
                <Select name="coefficient" label="Coeficiente de la fórmula" choices={{ '': 'Sin seleccionar', 5: 'Grupo original de hombres (+5)', '-161': 'Grupo original de mujeres (−161)' }}
                    value={form.coefficient ?? ''} onChange={event => set('coefficient', event.target.value)} />
            </div>
            <label className="check"><input type="checkbox" checked={form.comparable} onChange={event => set('comparable', event.target.checked)} /> Mis mediciones de peso se toman en condiciones comparables</label>
        </section>
        <section className="card stack">
            <h2>Preferencias</h2>
            <div className="grid-form">
                <label>Zona horaria<input list="timezones" value={form.timezone} onChange={event => set('timezone', event.target.value)} required /><datalist id="timezones">
                    {['America/Mexico_City', 'America/Tijuana', 'America/Cancun', 'America/Monterrey', 'UTC'].map(zone => <option key={zone} value={zone} />)}
                </datalist></label>
                <Select name="start" label="Pantalla de entrada" choices={options.start} value={form.start} onChange={event => set('start', event.target.value)} />
            </div>
            <label className="check"><input type="checkbox" checked={form.tips} onChange={event => set('tips', event.target.checked)} /> Mostrar avisos de registro</label>
            <a href="#help">Abrir ayuda</a>
        </section>
        <Notice feedback={action.feedback} />
        <div className="actions"><button disabled={action.busy}>Guardar perfil</button><a className="button secondary" href="#home">Cancelar</a></div>
    </form>;
}

export function Activity({ dashboard, user, refresh }) {
    const [type, setType] = useState('steps');
    const [requestId, setRequestId] = useState(() => crypto.randomUUID());
    const [value, setValue] = useState('');
    const action = useAction();
    const unit = { steps: 'pasos', sport: 'min', weight: 'kg' }[type];
    function submit(event) {
        event.preventDefault();
        const form = Object.fromEntries(new FormData(event.currentTarget));
        action.run(async () => {
            const { record } = await api('observations', 'POST', { ...form, type, value, request_id: requestId });
            setRequestId(crypto.randomUUID());
            setValue('');
            refresh();
            return 'Guardado · ' + record.value + ' ' + record.unit + ' · ' + shortDate(record.day);
        });
    }
    return <section className="card stack">
        <h2>Registrar actividad</h2>
        <form className="stack" onSubmit={submit}>
            <Select name="type" label="Tipo de registro" choices={types} value={type} onChange={event => { setType(event.target.value); setValue(''); }} />
            {type === 'sport' && <label>Deporte<input name="sport" maxLength={60} placeholder="Ej. bicicleta" required /></label>}
            <div className="grid-form">
                <label>{types[type]} ({unit})<input type="number" value={value} onChange={event => setValue(event.target.value)} min={type === 'steps' ? 0 : type === 'weight' ? 0.01 : 1} max={type === 'steps' ? 200000 : type === 'weight' ? 500 : 1440} step={type === 'weight' ? '0.01' : 1} required /></label>
                <label>Fecha local<input name="day" type="date" defaultValue={dashboard.day} max={dashboard.day} required /></label>
            </div>
            {user.profile?.tips !== false && <p className="muted">Fuente manual · Comprueba la fecha y la unidad antes de guardar.</p>}
            <Notice feedback={action.feedback} />
            <div className="actions"><button disabled={action.busy}>Guardar registro</button><a className="button secondary" href="#history">Ver historial</a></div>
        </form>
    </section>;
}

export function History({ dashboard }) {
    const initial = { from: shiftDate(dashboard.day, -13), to: dashboard.day, type: '' };
    const [filters, setFilters] = useState(initial);
    const [query, setQuery] = useState(initial);
    const [page, setPage] = useState(1);
    const [workoutPage, setWorkoutPage] = useState(1);
    const resource = useResource('observations?' + new URLSearchParams({ ...query, page, workout_page: workoutPage }));
    const records = resource.data?.records;
    const workouts = resource.data?.workouts;
    return <div className="stack">
        <form className="card filters" onSubmit={event => { event.preventDefault(); setQuery(filters); setPage(1); setWorkoutPage(1); }}>
            <label>Desde<input type="date" value={filters.from} onChange={event => setFilters({ ...filters, from: event.target.value })} required /></label>
            <label>Hasta<input type="date" value={filters.to} onChange={event => setFilters({ ...filters, to: event.target.value })} required /></label>
            <Select name="type" label="Tipo" choices={{ '': 'Todos', ...types }} value={filters.type} onChange={event => setFilters({ ...filters, type: event.target.value })} />
            <button>Filtrar</button>
        </form>
        {!records ? <LoadState resource={resource} /> : <>
            <section className="card stack"><h2>Observaciones</h2>
                <p className="muted">{records.total} registros · Los días sin observaciones se consideran sin datos.</p>
                {records.data.length === 0 && <p>Sin registros en este periodo. <a href="#activity">Registrar actividad</a></p>}
                <ul className="rows">{records.data.map(record => <li key={record.id}>
                    <details><summary>{shortDate(record.day)} · {record.sport || types[record.type]} · <strong>{record.value} {record.unit}</strong></summary><p>Fecha local {record.day} · Fuente {record.source}</p></details>
                </li>)}</ul>
                <Pagination data={records} setPage={setPage} />
            </section>
            <section className="card stack"><h2>Entrenamientos</h2>
                {workouts.total === 0 && <p>Sin entrenamientos registrados en este periodo.</p>}
                <ul className="rows">{workouts.data.map(workout => <li key={workout.id}>
                    {shortDate(workout.day)} · {labels[workout.status]}{workout.difficulty && ' · ' + labels[workout.difficulty]}
                </li>)}</ul>
                <Pagination data={workouts} setPage={setWorkoutPage} />
            </section>
        </>}
    </div>;
}

function Pagination({ data, setPage }) {
    if (data.last_page <= 1) return null;
    return <div className="actions">
        <button className="secondary" disabled={data.current_page === 1} onClick={() => setPage(data.current_page - 1)}>Anterior</button>
        <span>Página {data.current_page} de {data.last_page}</span>
        <button className="secondary" disabled={data.current_page === data.last_page} onClick={() => setPage(data.current_page + 1)}>Siguiente</button>
    </div>;
}

export function Energy() {
    const energy = useResource('energy');
    const trends = useResource('trends');
    return <div className="stack">
        <section className="card stack">
            <h2>Rango de mantenimiento</h2>
            {!energy.data ? <LoadState resource={energy} /> : energy.data.message ? <>
                <p>{energy.data.message}</p><div className="actions"><a href="#profile">Abrir perfil</a><a href="#privacy">Abrir privacidad</a></div>
            </> : <>
                <p className="range">{energy.data.low.toLocaleString('es-MX')}–{energy.data.high.toLocaleString('es-MX')} <small>kcal/día</small></p>
                <p>{shortDate(energy.data.date)} · Estimación orientativa del gasto diario.</p>
                <details><summary>Cómo se calculó</summary><p>{energy.data.method}. Usa {energy.data.inputs.age} años, {energy.data.inputs.height} cm, {energy.data.inputs.weight} kg, coeficiente {energy.data.inputs.coefficient} y factores de actividad entre {energy.data.factors.join(' y ')}. El rango refleja los supuestos del cálculo y puede diferir del gasto real.</p></details>
            </>}
        </section>
        <section className="card stack">
            <h2>Tendencia de peso</h2>
            {!trends.data ? <LoadState resource={trends} /> : <>
                <ul className="rows">{trends.data.weeks.map(week => <li key={week.from}>{shortDate(week.from)} a {shortDate(week.to)} · {week.count} días con medición</li>)}</ul>
                {trends.data.delta == null ? <p>Cobertura insuficiente. Se requieren tres días con mediciones por semana durante dos semanas completas y comparables.</p>
                    : <p>El promedio observado cambió <strong>{trends.data.delta > 0 ? '+' : ''}{trends.data.delta} kg</strong> entre semanas. La estimación de mantenimiento se conserva.</p>}
                {!trends.data.comparable && <a href="#profile">Revisar comparabilidad en Perfil</a>}
            </>}
        </section>
    </div>;
}

export function Plan({ user, dashboard, coachWeek, setCoachWeek, refresh }) {
    const [week, setWeek] = useState(coachWeek ?? dashboard.week);
    const [selectedDay, setSelectedDay] = useState(null);
    const [drafting, setDrafting] = useState(false);
    const [selected, setSelected] = useState(user.profile?.days ?? []);
    const [minutes, setMinutes] = useState(user.profile?.minutes ?? 25);
    const [replaces, setReplaces] = useState(null);
    const resource = useResource('plan?week=' + week);
    const action = useAction();
    const current = resource.data;
    const sessions = current?.plan?.sessions ?? [];
    const dates = days.map((_, index) => shiftDate(week, index));
    const today = dates.indexOf(dashboard.day) + 1;
    const activeDay = selectedDay ?? (today || sessions[0]?.day || 1);
    const session = sessions.find(item => item.day === activeDay);
    const recorded = current?.workouts.find(item => item.session_id === session?.id);
    const activeDate = dates[activeDay - 1];
    const canPlan = user.profile && !user.profile.risk && week >= dashboard.week;
    function move(date) {
        setWeek(date);
        setSelectedDay(null);
        setCoachWeek(null);
        setDrafting(false);
    }
    function edit(proposal) {
        setSelected(proposal?.sessions.map(item => item.day) ?? (sessions.length ? sessions.map(item => item.day) : user.profile?.days ?? []));
        setMinutes(proposal?.sessions[0]?.minutes ?? user.profile?.minutes ?? 25);
        setReplaces(proposal?.id ?? null);
        setDrafting(true);
    }
    function draft(event) {
        event.preventDefault();
        action.run(async () => {
            await api('proposals', 'POST', { week, days: selected, minutes, replaces });
            setDrafting(false);
            resource.reload();
            return 'Vista previa generada.';
        });
    }
    function decide(id, decision) {
        action.run(async () => {
            await api('proposals/' + id, 'POST', { action: decision });
            setDrafting(false);
            resource.reload();
            if (decision === 'accept') refresh();
            return decision === 'accept' ? 'Cambios confirmados.' : 'Propuesta descartada.';
        });
    }
    return <div className="stack">
        <div className="week-controls card">
            <button className="secondary" aria-label="Semana anterior" onClick={() => move(shiftDate(week, -7))}>←</button>
            <strong>{shortDate(week)} al {shortDate(shiftDate(week, 6))}</strong>
            <button className="secondary" aria-label="Semana siguiente" onClick={() => move(shiftDate(week, 7))}>→</button>
        </div>
        {week !== dashboard.week && <button className="plain today-link" onClick={() => move(dashboard.week)}>Volver a esta semana</button>}
        <Notice feedback={action.feedback} />
        {!current ? <LoadState resource={resource} /> : <>
            <section className="card stack">
                <div className="section-heading">
                    <div><h2>{current.plan ? 'Tu semana de entrenamiento' : 'Prepara tu entrenamiento'}</h2>
                        {current.plan && <p className="muted">{sessions.filter(item => current.workouts.some(workout => workout.session_id === item.id && workout.status === 'completed')).length} de {sessions.length} sesiones completadas</p>}
                    </div>
                    {canPlan && !drafting && !current.proposal && <button disabled={action.busy} className={current.plan ? 'secondary' : ''} onClick={() => edit(null)}>{current.plan ? 'Ajustar semana' : 'Preparar rutina'}</button>}
                </div>
                {user.profile?.risk && <p className="notice">Personalización en pausa. Consulta a un profesional de salud antes de continuar.</p>}
                {!user.profile && <p>Indica dónde entrenas y qué días tienes disponibles. <a href="#profile">Configurar perfil</a></p>}
                {current.plan && <div className="week-days" role="group" aria-label="Días de entrenamiento">
                    {days.map((day, index) => {
                        const item = sessions.find(candidate => candidate.day === index + 1);
                        const entry = current.workouts.find(workout => workout.session_id === item?.id);
                        const state = entry ? labels[entry.status] : item ? 'Entreno' : 'Descanso';
                        return <button key={day} aria-label={day + ', ' + shortDate(dates[index]) + ', ' + state}
                            aria-pressed={activeDay === index + 1} onClick={() => setSelectedDay(index + 1)}>
                            <strong>{day.slice(0, 3)}</strong><span>{Number(dates[index].slice(-2))}</span><small>{state}</small>
                        </button>;
                    })}
                </div>}
            </section>
            {drafting && <form className="card stack" onSubmit={draft}>
                <h2>{replaces ? 'Editar propuesta' : 'Disponibilidad de esta semana'}</h2>
                <Days value={selected} onChange={setSelected} />
                <label>Minutos por sesión<input type="number" value={minutes} min={10} max={90} required onChange={event => setMinutes(event.target.value)} /></label>
                <div className="actions"><button disabled={action.busy}>Crear vista previa</button><button className="secondary" type="button" onClick={() => setDrafting(false)}>Cancelar</button></div>
            </form>}
            {current.proposal && !drafting && <section className="card stack preview">
                <h2>Revisa tu rutina</h2>
                <p>Comprueba los días y los ejercicios antes de guardar.</p>
                <ul className="rows">
                    {[['Días añadidos', 'added'], ['Días retirados', 'removed'], ['Días modificados', 'changed']].map(([label, key]) =>
                        <li key={key}>{label} · {current.proposal[key].map(day => days[day - 1]).join(', ') || 'Ninguno'}</li>)}
                    {current.proposal.sessions.map(item => <li key={item.id}><details>
                        <summary>{days[item.day - 1]} · {item.title} · {item.minutes} min</summary>
                        <SessionBlocks session={item} />
                    </details></li>)}
                </ul>
                <div className="actions">
                    <button disabled={action.busy} onClick={() => decide(current.proposal.id, 'accept')}>Aceptar cambios</button>
                    <button className="secondary" disabled={action.busy} onClick={() => edit(current.proposal)}>Editar propuesta</button>
                    <button className="plain" disabled={action.busy} onClick={() => decide(current.proposal.id, 'reject')}>Rechazar propuesta</button>
                </div>
            </section>}
            {current.plan && <section className="card stack" aria-label="Sesión del día">
                <div className="session-head">
                    <p className="muted">{activeDate === dashboard.day ? 'Hoy' : days[activeDay - 1]} · {shortDate(activeDate)}</p>
                    <h2>{session?.title ?? 'Día de descanso'}</h2>
                    {session && <p>{[session.location, session.minutes + ' min', recorded && labels[recorded.status]].filter(Boolean).join(' · ')}</p>}
                </div>
                {session ? <>
                    <SessionBlocks session={session} />
                    {recorded
                        ? <p className="notice" role="status">Sesión {labels[recorded.status].toLowerCase()} · {shortDate(recorded.day)}{recorded.difficulty && ' · Dificultad ' + labels[recorded.difficulty].toLowerCase()}</p>
                        : activeDate <= dashboard.day && !user.profile?.risk && <Workout key={session.id} session={session} week={week} date={activeDate} today={dashboard.day} reload={() => {
                            resource.reload();
                            refresh();
                        }} />}
                </> : <p className="muted">Puedes elegir otro día del calendario para ver sus ejercicios.</p>}
            </section>}
        </>}
    </div>;
}

function SessionBlocks({ session }) {
    if (!session.blocks) return <div className="stack">
        <p>{session.reason} {session.equipment?.join(', ')}.</p>
        <ul>{session.items?.map(item => <li key={item}>{item}</li>)}</ul>
    </div>;

    return <div className="session-blocks">
        {session.blocks.map(block => <section className="session-block" key={block.title}>
            <div className="section-heading"><h3>{block.title}</h3><span>{block.minutes} min</span></div>
            <p className="muted">{block.note}</p>
            {block.exercises.length > 0 && <ol className="exercise-list">
                {block.exercises.map(item => <li key={item.name}>
                    <strong>{item.name}</strong><span>{item.dose} · {item.equipment}</span>
                    <small>{item.tip}</small>
                </li>)}
            </ol>}
        </section>)}
    </div>;
}

function Workout({ session, week, date, today, reload }) {
    const action = useAction();
    return <form className="workout stack" onSubmit={event => {
        event.preventDefault();
        const fields = Object.fromEntries(new FormData(event.currentTarget, event.nativeEvent.submitter));
        action.run(async () => {
            await api('workouts', 'POST', { ...fields, week, session_id: session.id });
            reload();
        });
    }}>
        <h3>Registrar sesión</h3>
        <Select name="difficulty" label="Dificultad opcional" choices={{ '': 'Sin indicar', easy: labels.easy, normal: labels.normal, hard: labels.hard }} />
        <details><summary>Cambiar fecha de realización</summary>
            <label>Fecha de realización<input type="date" name="day" defaultValue={date} min={week} max={today < shiftDate(week, 6) ? today : shiftDate(week, 6)} required /></label>
        </details>
        <Notice feedback={action.feedback} />
        <div className="actions"><button name="status" value="completed" disabled={action.busy}>Marcar completada</button>
            <button className="secondary" name="status" value="skipped" disabled={action.busy}>Marcar omitida</button></div>
    </form>;
}

export function Coach({ user, dashboard, setCoachWeek }) {
    const [week, setWeek] = useState(dashboard.week);
    const [selected, setSelected] = useState([]);
    const [question, setQuestion] = useState('');
    const [conversation, setConversation] = useState([]);
    const action = useAction();
    if (!user.permissions?.coach) return <section className="card stack">
        <h2>Entrenador desactivado</h2><p>Puedes autorizar el envío de consultas a OpenAI desde Privacidad.</p>
        <div className="actions"><a className="button" href="#privacy">Abrir privacidad</a><a href="#plan">Usar plan manual</a></div>
    </section>;
    return <section className="card stack">
        <h2>Consulta sobre FitPilot</h2>
        <p className="muted">Escribe una pregunta sobre tu actividad, calorías o calendario. Evita incluir datos personales o de salud.</p>
        {conversation.length > 0 && <div className="messages" aria-live="polite">{conversation.map(({ prompt, reply }, index) => <div className="exchange" key={index}>
            <p className="prompt">{prompt}</p><div className="notice">{reply.message}
                {(reply.proposal || reply.manual || reply.link) && <div><a href={'#' + (reply.link ?? 'plan')}>{reply.proposal ? 'Revisar propuesta' : 'Abrir sección'}</a></div>}
            </div>
        </div>)}</div>}
        <form className="stack" onSubmit={event => {
            event.preventDefault();
            action.run(async () => {
                const reply = await api('coach', 'POST', { question, days: selected, week });
                if (reply.proposal) setCoachWeek(week);
                setConversation(previous => [...previous, { prompt: question, reply }].slice(-8));
                setQuestion('');
            });
        }}>
            <label>Tu consulta<textarea value={question} onChange={event => setQuestion(event.target.value)} maxLength={350} rows={3} required placeholder="¿Cómo reorganizo mi semana?" /></label>
            <Days value={selected} onChange={setSelected} title="Nuevos días, si quieres adaptar el plan" />
            <Select name="week" label="Semana a revisar" value={week} onChange={event => setWeek(event.target.value)} choices={{ [dashboard.week]: 'Esta semana', [shiftDate(dashboard.week, 7)]: 'Próxima semana' }} />
            <Notice feedback={action.feedback} />
            <div className="actions"><button disabled={action.busy}>{action.busy ? 'Consultando…' : 'Enviar consulta'}</button></div>
        </form>
    </section>;
}

export function Privacy({ user, update, onDeleted }) {
    const [energy, setEnergy] = useState(!!user.permissions?.energy);
    const [coach, setCoach] = useState(!!user.permissions?.coach);
    const [operation, setOperation] = useState(null);
    const permissionsAction = useAction();
    const rightsAction = useAction();
    return <div className="stack">
        <form className="card stack" onSubmit={event => {
            event.preventDefault();
            permissionsAction.run(async () => {
                update(await api('permissions', 'PUT', { energy, coach }));
                return 'Permisos actualizados.';
            });
        }}>
            <h2>Permisos opcionales</h2>
            <label className="permission">
                <input type="checkbox" checked={energy} onChange={event => setEnergy(event.target.checked)} />
                <span><strong>Calorías de mantenimiento</strong><small>Usar los datos voluntarios de tu perfil para calcular el rango.</small></span>
            </label>
            <label className="permission">
                <input type="checkbox" checked={coach} onChange={event => setCoach(event.target.checked)} />
                <span><strong>Entrenador con IA</strong><small>Enviar el texto de tus consultas a OpenAI para identificar cómo ayudarte.</small></span>
            </label>
            {user.permissions?.date && <p className="muted">Última decisión · {new Date(user.permissions.date).toLocaleString('es-MX')} · {user.permissions.version}</p>}
            <Notice feedback={permissionsAction.feedback} />
            <div className="actions"><button disabled={permissionsAction.busy}>Guardar permisos</button></div>
        </form>
        <section className="card stack">
            <h2>Tus datos</h2>
            <div className="actions"><button className="secondary" onClick={() => setOperation('export')}>Exportar mis datos</button>
                <button className="danger" onClick={() => setOperation('delete')}>Eliminar cuenta</button></div>
            {operation && <form className="stack" key={operation} onSubmit={event => {
                event.preventDefault();
                const form = new FormData(event.currentTarget);
                rightsAction.run(async () => {
                    if (operation === 'delete') {
                        await api('account', 'DELETE', { password: form.get('password'), confirm: form.has('confirm') });
                        await onDeleted();
                        return;
                    }
                    const data = await api('export', 'POST', { password: form.get('password') });
                    const url = URL.createObjectURL(new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' }));
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = 'fitpilot-datos.json';
                    link.click();
                    setTimeout(() => URL.revokeObjectURL(url), 3000);
                    setOperation(null);
                    return 'Exportación preparada.';
                });
            }}>
                <label>Confirma tu contraseña<input type="password" name="password" autoComplete="current-password" required /></label>
                {operation === 'delete' && <label className="check"><input type="checkbox" name="confirm" required /> Confirmo que la cuenta y sus registros se eliminarán de forma permanente.</label>}
                <div className="actions"><button className={operation === 'delete' ? 'danger' : ''} disabled={rightsAction.busy}>{operation === 'delete' ? 'Eliminar definitivamente' : 'Descargar archivo'}</button>
                    <button type="button" className="plain" onClick={() => setOperation(null)}>Cancelar</button></div>
            </form>}
            <Notice feedback={rightsAction.feedback} />
        </section>
    </div>;
}
