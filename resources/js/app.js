import './bootstrap';
import axios from 'axios'

console.log('halo bang')

async function run() {
    const res = await axios.get('https://jsonplaceholder.typicode.com/todos/1')
    console.log(res.data)
}

run()