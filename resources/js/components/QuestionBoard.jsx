import React, { useState, useEffect } from 'react';

export default function QuestionBoard({
    categoryId,
    level,
    questionId,
    questionContent,
    answers,
    correctAnswer,
    actionUrl,
    csrfToken,
}) {
    const storageKey = `milionerzy_lifelines_cat_${categoryId}`;

    // Przy pytaniu nr 1 czyścimy zużyte koła (start nowej gry)
    if (level === 1 && typeof window !== 'undefined') {
        sessionStorage.removeItem(storageKey);
    }

    const savedState =
        typeof window !== 'undefined'
            ? JSON.parse(sessionStorage.getItem(storageKey) || '{}')
            : {};

    const [used5050, setUsed5050] = useState(Boolean(savedState.used5050));
    const [usedAudience, setUsedAudience] = useState(Boolean(savedState.usedAudience));
    const [eliminatedLetters, setEliminatedLetters] = useState([]);
    const [hint, setHint] = useState(null);

    useEffect(() => {
        sessionStorage.setItem(
            storageKey,
            JSON.stringify({ used5050, usedAudience })
        );
    }, [used5050, usedAudience, storageKey]);

    const handle5050 = () => {
        const wrongLetters = Object.keys(answers).filter(
            (letter) => letter !== correctAnswer
        );
        // Losujemy 2 z 3 błędnych odpowiedzi do usunięcia
        const shuffledWrong = [...wrongLetters].sort(() => Math.random() - 0.5);
        const toRemove = shuffledWrong.slice(0, 2);

        setEliminatedLetters(toRemove);
        setUsed5050(true);
        setHint('Koło 50:50 — dwie błędne odpowiedzi zostały odrzucone z tablicy.');
    };

    const handleAudience = () => {
        const availableLetters = Object.keys(answers).filter(
            (letter) => !eliminatedLetters.includes(letter)
        );

        // Losujemy realistyczny wynik dla poprawnej odpowiedzi (54% - 81%)
        const correctPct = Math.floor(Math.random() * 28) + 54;
        let remaining = 100 - correctPct;

        const results = {};
        const others = availableLetters.filter((l) => l !== correctAnswer);

        others.forEach((letter, index) => {
            if (index === others.length - 1) {
                results[letter] = remaining;
            } else {
                const share = Math.floor(Math.random() * (remaining + 1));
                results[letter] = share;
                remaining -= share;
            }
        });
        results[correctAnswer] = correctPct;

        const summary = availableLetters
            .map((l) => `${l}: ${results[l]}%`)
            .join(' | ');

        setUsedAudience(true);
        setHint(`Wyniki głosowania publiczności — ${summary}`);
    };

    return (
        <div>
            <div
                style={{
                    marginBottom: '20px',
                    padding: '12px',
                    background: '#0b132b',
                    borderRadius: '6px',
                }}
            >
                <div style={{ display: 'flex', gap: '10px', flexWrap: 'wrap' }}>
                    <button
                        type="button"
                        className="btn"
                        disabled={used5050}
                        onClick={handle5050}
                        style={{ opacity: used5050 ? 0.4 : 1 }}
                    >
                        Koło 50:50 {used5050 ? '(zużyte)' : ''}
                    </button>
                    <button
                        type="button"
                        className="btn"
                        disabled={usedAudience}
                        onClick={handleAudience}
                        style={{ opacity: usedAudience ? 0.4 : 1 }}
                    >
                        Pytanie do publiczności {usedAudience ? '(zużyte)' : ''}
                    </button>
                </div>
                {hint && (
                    <p style={{ color: '#f39c12', marginTop: '10px', marginBottom: 0 }}>
                        {hint}
                    </p>
                )}
            </div>

            <div
                style={{
                    background: '#0b132b',
                    padding: '15px',
                    borderRadius: '6px',
                    margin: '20px 0',
                }}
            >
                <h3>{questionContent}</h3>
            </div>

            <form method="POST" action={actionUrl}>
                <input type="hidden" name="_token" value={csrfToken} />
                <input type="hidden" name="question_id" value={questionId} />

                {Object.entries(answers).map(([letter, answerText]) => {
                    if (eliminatedLetters.includes(letter)) {
                        return null;
                    }
                    return (
                        <button
                            key={letter}
                            type="submit"
                            name="answer"
                            value={letter}
                            className="answer-box"
                        >
                            <strong>{letter}:</strong> {answerText}
                        </button>
                    );
                })}
            </form>
        </div>
    );
}