import React from 'react'
import { usePage } from '@inertiajs/react'

export default function students() {
  const { name, last_name } = usePage().props;

  return (
    <div>
        <h1>Student Index Page</h1>
        <p>Name: {name}</p>
        <p>last Name: {last_name}</p>
    </div>
  )
}
