import React, { useState } from 'react';

export default function CategoryBrowser({ categories }) {
    const [search, setSearch] = useState('');

    const filtered = categories.filter((cat) =>
        cat.name.toLowerCase().includes(search.toLowerCase())
    );

    return (
        <div>
            <input
                type="text"
                placeholder="Szukaj kategorii na żywo (React)..."
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                style={{
                    width: '100%',
                    padding: '12px 16px',
                    marginBottom: '20px',
                    borderRadius: '10px',
                    border: '1px solid #3a506b',
                    background: 'rgba(11, 19, 43, 0.9)',
                    color: '#ffffff',
                    boxSizing: 'border-box',
                    fontSize: '0.95rem',
                }}
            />

            {filtered.length === 0 ? (
                <p style={{ textAlign: 'center', color: '#cbd5e1' }}>
                    Brak kategorii pasujących do wyszukiwania.
                </p>
            ) : (
                <div className="categories-grid">
                    {filtered.map((category) => (
                        <div
                            key={category.id}
                            className="category-card"
                            style={{
                                display: 'flex',
                                flexDirection: 'column',
                                justifyContent: 'space-between',
                                textAlign: 'center',
                                marginBottom: 0,
                            }}
                        >
                            <div>
                                <h3>{category.name}</h3>
                                <p style={{ color: '#cbd5e1', fontSize: '0.95rem', marginBottom: '18px' }}>
                                    {category.description}
                                </p>
                            </div>
                            <div>
                                <a href={`/gra/${category.id}`} className="btn" style={{ width: '80%' }}>
                                    Wybierz kategorię
                                </a>
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}