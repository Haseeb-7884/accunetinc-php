// Finds the written answer that fits a visitor's question.

const STOP = new Set(['a', 'an', 'the', 'i', 'my', 'me', 'we', 'our', 'you', 'your', 'is', 'are', 'do', 'does', 'can', 'to', 'of', 'for', 'in', 'on', 'it', 'and', 'or', 'with', 'be', 'will', 'what', 'how', 'please']);

const words = (text) =>
    text.toLowerCase().replace(/[^a-z0-9@./+\s-]/g, ' ').split(/\s+/).filter((w) => w && !STOP.has(w));

/** Singular and plural count the same ("phones" matches "phone"). */
const stem = (word) => (word.length > 3 && !word.endsWith('ss') ? word.replace(/s$/, '') : word);

/** A matching word counts once, a matching phrase twice. */
function score(input, keywords) {
    const text = input.toLowerCase();
    const tokens = new Set(words(input).map(stem));
    return keywords.reduce((sum, k) => {
        if (k.includes(' ')) return sum + (text.includes(k) ? 2 : 0);
        return sum + (tokens.has(stem(k)) ? 1 : 0);
    }, 0);
}

function best(list, points) {
    let winner = null;
    let top = 0;
    for (const item of list) {
        const s = points(item);
        if (s > top) [winner, top] = [item, s];
    }
    return [winner, top];
}

/** Words that mean "something is broken": the assistant offers the issue check. */
export const looksLikeProblem = (input) =>
    /\b(not working|doesn'?t work|won'?t|can'?t|cannot|error|broken|down|issue|problem|fail|failing|stopped|slow|hacked|bounce|spam|crash)/i.test(input);

/**
 * Only a clear keyword match counts. If the question sounds like a different service the
 * result says so ({ other }), and an empty result means there is no written answer.
 */
export function matchQuestion(questions, others, input) {
    if (!words(input).length) return {};
    const [qa, qaScore] = best(questions, (q) => score(input, q.keywords));
    const [other, otherScore] = best(others, (o) => score(input, o.words) * 2);
    if (other && otherScore > qaScore) return { other };
    return qa ? { qa } : {};
}
