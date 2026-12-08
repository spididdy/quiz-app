import React from 'react';
import ReactDOM from 'react-dom/client';
import CategoryBrowser from './components/CategoryBrowser';
import QuestionBoard from './components/QuestionBoard';

const categoriesRoot = document.getElementById('react-categories');
if (categoriesRoot) {
    const categories = JSON.parse(categoriesRoot.dataset.categories);
    ReactDOM.createRoot(categoriesRoot).render(
        <React.StrictMode>
            <CategoryBrowser categories={categories} />
        </React.StrictMode>
    );
}

const boardRoot = document.getElementById('react-question-board');
if (boardRoot) {
    const props = JSON.parse(boardRoot.dataset.props);
    ReactDOM.createRoot(boardRoot).render(
        <React.StrictMode>
            <QuestionBoard {...props} />
        </React.StrictMode>
    );
}