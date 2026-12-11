import React, { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { api, watchSessionLoss } from './api';
import { Activity, Energy, History, Plan, Coach, Privacy, Profile } from './screens';
import '../css/fitpilot.css';

export function useAction() {
    const running = useRef(false);
    const [busy, setBusy] = useState(false);
    const [feedback, setFeedback] = useState(null);
    async function run(task) {
        if (running.current) return;
        running.current = true;
        setFeedback(null);
        setBusy(true);
        try {
            const message = await task();
            if (message) setFeedback({ message });
        } catch (error) {
            setFeedback({ error: true, message: error.message });
        } finally {
            running.current = false;
            setBusy(false);
        }
    }
    return { busy, feedback, run };
}

export function Notice({ feedback }) {
    return feedback && <p className={feedback.error ? 'notice error' : 'notice'} role={feedback.error ? 'alert' : 'status'}>{feedback.message}</p>;
}

export function useResource(endpoint, { keepData = false } = {}) {
    const [data, setData] = useState(null);
    const [error, setError] = useState(null);
    const [revision, setRevision] = useState(0);
    useEffect(() => {
        let active = true;
        if (!keepData) setData(null);
        setError(null);
        api(endpoint).then(result => {
            if (active) setData(result);
        }).catch(reason => {
            if (active) setError(reason.message);
        });
        return () => { active = false; };
    }, [endpoint, revision, keepData]);
    return { data, error, reload: () => setRevision(value => value + 1) };
}

export function LoadState({ resource }) {
    return resource.error
        ? <><Notice feedback={{ error: true, message: resource.error }} /><button className="secondary" onClick={resource.reload}>Reintentar</button></>
        : <p role="status">Cargando…</p>;
}

export const shortDate = date => new Intl.DateTimeFormat('es-MX', {
    day: 'numeric', month: 'short', timeZone: 'UTC',
}).format(new Date(date + 'T12:00:00Z'));

export function shiftDate(date, days) {
    const value = new Date(date + 'T12:00:00Z');
    value.setUTCDate(value.getUTCDate() + days);
    return value.toISOString().slice(0, 10);
}

function Brand() {
    return <div className="brand"><img src="/fitpilot-icon.png" alt="" /> <span>FitPilot</span></div>;
}

function Access({ user, onSession, sessionNotice }) {
    const resetToken = window.location.pathname.startsWith('/restablecer/') ? window.location.pathname.split('/').at(-1) : null;
    const [mode, setMode] = useState(resetToken ? 'reset' : 'login');
    const action = useAction();
    const modes = { login: 'Iniciar sesión', register: 'Crear cuenta', forgot: 'Recuperar acceso', reset: 'Restablecer contraseña' };
    function submit(event) {
        event.preventDefault();
        const form = Object.fromEntries(new FormData(event.currentTarget));
        if (mode === 'reset') form.token = resetToken;
        action.run(async () => {
            const result = await api(mode, 'POST', form);
            if (result.user) onSession(result.user);
            if (mode === 'reset') {
                history.replaceState({}, '', '/');
                setMode('login');
            }
            return result.message;
        });
    }
    return <main className="access">
        <aside className="access-intro">
            <Brand />
            <div><span className="eyebrow">Actividad y bienestar</span><h1>Haz espacio para moverte.</h1>
                <p>Registra tu actividad y organiza una semana que se ajuste a tu tiempo.</p></div>
        </aside>
        <section className="access-panel">
            <Notice feedback={sessionNotice && { message: sessionNotice }} />
            {user ? <>
                <h2>Verifica tu correo</h2>
                <p>Enviamos un enlace a <strong>{user.email}</strong>. Ábrelo en este navegador.</p>
                <Notice feedback={action.feedback} />
                <div className="actions">
                    <button disabled={action.busy} onClick={() => action.run(async () => { await api('verify', 'POST'); return 'Enviamos un enlace nuevo.'; })}>Reenviar enlace</button>
                    <button className="secondary" onClick={() => action.run(async () => onSession((await api('logout', 'POST')).user))}>Cerrar sesión</button>
                </div>
            </> : <>
                <h2>{modes[mode]}</h2>
                <Notice feedback={action.feedback} />
                <form key={mode} className="stack" onSubmit={submit}>
                    {mode === 'register' && <label>Nombre<input name="name" autoComplete="name" maxLength={80} required /></label>}
                    <label>Correo electrónico<input type="email" name="email" autoComplete="email" defaultValue={mode === 'reset' ? new URLSearchParams(location.search).get('email') : ''} required /></label>
                    {mode !== 'forgot' && <label>Contraseña<input type="password" name="password" autoComplete={mode === 'login' ? 'current-password' : 'new-password'} minLength={mode === 'login' ? undefined : 8} maxLength={72} required /></label>}
                    {mode === 'reset' && <label>Confirma tu contraseña<input type="password" name="password_confirmation" autoComplete="new-password" required /></label>}
                    {mode === 'register' && <label className="check"><input type="checkbox" name="adult" required /> Tengo 18 años o más</label>}
                    <button disabled={action.busy}>{mode === 'forgot' ? 'Enviar enlace' : modes[mode]}</button>
                </form>
                <div className="actions access-links">
                    {mode !== 'login' && <button className="plain" onClick={() => setMode('login')}>Volver al acceso</button>}
                    {mode === 'login' && <>
                        <button className="plain" onClick={() => setMode('register')}>Crear cuenta</button>
                        <button className="plain" onClick={() => setMode('forgot')}>Olvidé mi contraseña</button>
                    </>}
                </div>
            </>}
        </section>
    </main>;
}

const navigation = [
    ['home', 'Inicio', 'home'], ['activity', 'Actividad', 'activity'], ['history', 'Historial', 'history'],
    ['energy', 'Calorías', 'energy'], ['plan', 'Entrenamiento', 'plan'], ['coach', 'Entrenador', 'coach'],
    ['profile', 'Perfil', 'profile'], ['privacy', 'Privacidad', 'privacy'], ['help', 'Ayuda', 'help'],
];

const iconPaths = {
    home: 'M3 10l9-7 9 7v10H3z M9 20v-6h6v6',
    activity: 'M2 12h5l3-7 4 14 3-7h5',
    history: 'M3 12a9 9 0 1 0 3-7L3 8 M3 3v5h5 M12 7v5l3 2',
    energy: 'M13 2L5 14h6l-1 8 9-12h-6z',
    plan: 'M4 5h16v15H4z M4 9h16 M8 3v4 M16 3v4 M8 13h2 M14 13h2 M8 16h2',
    coach: 'M4 4h16v12H9l-5 4z M8 10h8',
    profile: 'M7 8a5 5 0 1 0 10 0 5 5 0 0 0-10 0z M3 21a9 9 0 0 1 18 0',
    privacy: 'M12 2l8 4v6c0 5-5 8-8 10-3-2-8-5-8-10V6z M8 12l3 3 5-6',
    help: 'M3 12a9 9 0 1 0 18 0 9 9 0 1 0-18 0z M9 9a3 3 0 0 1 6 0c0 2-3 2-3 5 M12 17h.01',
};

function Icon({ name }) {
    return <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.65" strokeLinecap="round" strokeLinejoin="round"><path d={iconPaths[name]} /></svg>;
}

function Home({ user, dashboard }) {
    const { day, steps, sport_minutes, weight, plan_version, completed } = dashboard;
    const number = value => value == null ? '—' : Number(value).toLocaleString('es-MX');
    return <>
        <section className="hero">
            <div className="hero-copy">
                <p className="eyebrow">{shortDate(day)} · Tu resumen</p>
                <h1>Hola, {user.name.split(' ')[0]}.</h1>
                <p>Registra cómo te moviste hoy o revisa tu próxima sesión.</p>
                <a href="#activity" className="button accent">Registrar actividad <span aria-hidden="true">↗</span></a>
            </div>
            <div className="hero-art" aria-hidden="true"><i></i><i></i><i></i></div>
        </section>
        {!user.profile && <div className="notice">Configura tu disponibilidad para preparar tu plan. <a href="#profile">Completar perfil</a></div>}
        <section>
            <div className="section-heading"><h2>Actividad de hoy</h2><a href="#history">Ver historial <span aria-hidden="true">→</span></a></div>
            <div className="metrics">
                {[['Pasos', steps, 'pasos', 'activity'], ['Deporte', sport_minutes, 'min', 'history'], ['Peso', weight, 'kg', 'energy']].map(([label, value, unit, icon]) =>
                    <article className="metric" key={label}><div className="metric-label"><Icon name={icon} /> {label}</div>
                        <p className="metric-value">{number(value)} <small>{value == null ? 'Sin registro' : unit}</small></p></article>)}
            </div>
        </section>
        <div className="home-tiles">
            <article className="card"><Icon name="plan" /><h2>Entrenamiento</h2><p>{plan_version ? completed + (completed === 1 ? ' sesión completada' : ' sesiones completadas') + ' esta semana.' : 'Prepara una rutina para los días que tienes disponibles.'}</p><a href="#plan">Ver entrenamiento →</a></article>
            <article className="card"><Icon name="energy" /><h2>Calorías de mantenimiento</h2><p>{user.permissions?.energy ? 'Consulta tu rango orientativo y las tendencias de peso.' : 'Activa el cálculo orientativo cuando quieras consultarlo.'}</p><a href="#energy">Ver calorías →</a></article>
        </div>
    </>;
}

function Help() {
    return <section className="card stack">
        <h2>Preguntas frecuentes</h2>
        <details><summary>¿Cómo registro mi actividad?</summary><p>Abre <a href="#activity">Actividad</a>, elige un tipo y guarda el valor con su fecha.</p></details>
        <details><summary>¿Cuándo cambia mi plan?</summary><p>El plan se actualiza cuando revisas la rutina y eliges Aceptar cambios. Abre Entrenamiento y selecciona un día para ver sus ejercicios.</p></details>
        <details><summary>¿Para qué sirve el entrenador?</summary><p>Ayuda a encontrar funciones y reorganizar el calendario. Las consultas sobre salud requieren atención profesional.</p></details>
        <details><summary>¿Dónde gestiono mis datos?</summary><p>Desde <a href="#privacy">Privacidad</a> puedes retirar permisos, exportar tu información o eliminar la cuenta.</p></details>
    </section>;
}

function Workspace({ user, onSession, sessionNotice }) {
    const getPage = () => navigation.some(([id]) => id === location.hash.slice(1))
        ? location.hash.slice(1) : user.profile?.start ?? (user.profile ? 'home' : 'profile');
    const [page, setPage] = useState(getPage);
    const [coachWeek, setCoachWeek] = useState(null);
    const result = useResource('dashboard', { keepData: true });
    const action = useAction();
    useEffect(() => {
        const navigate = () => {
            setPage(getPage());
            window.scrollTo(0, 0);
        };
        window.addEventListener('hashchange', navigate);
        return () => window.removeEventListener('hashchange', navigate);
    }, [user]);
    const title = navigation.find(([id]) => id === page)?.[1];
    let content = <LoadState resource={result} />;
    if (result.data) {
        const props = {
            user, dashboard: result.data, refresh: result.reload,
            update: patch => onSession({ ...user, ...patch }),
            onDeleted: async () => onSession((await api('session')).user),
            coachWeek, setCoachWeek,
        };
        const Screen = { home: Home, activity: Activity, history: History, energy: Energy, plan: Plan, coach: Coach, profile: Profile, privacy: Privacy, help: Help }[page];
        content = <Screen key={page} {...props} />;
    }
    return <div className="workspace">
        <a className="skip" href="#contenido" onClick={event => {
            event.preventDefault();
            document.getElementById('contenido').focus();
        }}>Ir al contenido</a>
        <aside className="sidebar">
            <Brand />
            <nav aria-label="Principal">
                {navigation.map(([id, label, icon]) => <a key={id} href={'#' + id} aria-current={id === page ? 'page' : undefined}><Icon name={icon} />{label}</a>)}
            </nav>
            <div className="sidebar-end"><span className="avatar">{user.name.trim()[0]?.toUpperCase()}</span>
                <strong>{user.name}</strong><button className="plain" disabled={action.busy} onClick={() => action.run(async () => {
                    history.replaceState({}, '', '/');
                    onSession((await api('logout', 'POST')).user);
                })}>Salir</button></div>
        </aside>
        <main className="workspace-main" id="contenido" tabIndex={-1}>
            <Notice feedback={sessionNotice && { message: sessionNotice }} />
            <Notice feedback={action.feedback} />
            {page !== 'home' && <header className="page-title"><h1>{title}</h1></header>}
            {content}
        </main>
    </div>;
}

function App() {
    const session = useResource('session');
    const [user, setUser] = useState(undefined);
    const [sessionNotice, setSessionNotice] = useState(null);
    useEffect(() => watchSessionLoss(next => {
        setUser(next.user);
        setSessionNotice(next.message);
    }), []);
    const current = user === undefined ? session.data?.user : user;
    if (current === undefined) return <main className="startup"><Brand /><LoadState resource={session} /></main>;
    const updateSession = next => {
        setUser(next);
        setSessionNotice(null);
    };
    return current?.verified
        ? <Workspace key={current.id} user={current} onSession={updateSession} sessionNotice={sessionNotice} />
        : <Access key={current?.id ?? 'guest'} user={current} onSession={updateSession} sessionNotice={sessionNotice} />;
}

createRoot(document.getElementById('app')).render(<App />);
