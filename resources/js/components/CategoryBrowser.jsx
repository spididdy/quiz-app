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
                    padding: '10px',
                    marginBottom: '15px',
                    borderRadius: '6px',
                    border: '1px solid #3a506b',
                    background: '#0b132b',
                    color: '#ffffff',
                    boxSizing: 'border-box',
                }}
            />

            {filtered.length === 0 ? (
                <p>Brak kategorii pasujących do wyszukiwania.</p>
            ) : (
                filtered.map((category) => (
                    <div key={category.id} className="category-card">
                        <h3>{category.name}</h3>
                        <p>{category.description}</p>
                        <a href={`/gra/${category.id}`} className="btn">
                            Wybierz kategorię
                        </a>
                    </div>
                ))
            )}
        </div>
    );
}