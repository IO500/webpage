<?php $this->assign('title', 'Find Phase Specification'); ?>

<div class="content">
    <h2>The IO500 Foundation Steering Committee Rules - Version 2.0</h2>

    <h3>IO500 <span class="code">find</span> Phase Definition</h3>

    <h4>Execution Context</h4>

    <p>
        The mandatory <span class="code">find</span> phase executes after all
        four write phases (<span class="code">ior-easy-write</span>,
        <span class="code">mdtest-easy-write</span>,
        <span class="code">ior-hard-write</span>, and
        <span class="code">mdtest-hard-write</span>) complete. A reference
        <span class="code">timestampfile</span> is created in the result
        directory after <span class="code">mdtest-easy-write</span> and before
        <span class="code">ior-hard-write</span>.
    </p>

    <h4>Required Behavior</h4>

    <p>
        The <span class="code">find</span> tool must traverse the entire
        benchmark data directory (<span class="code">&lt;datadir&gt;</span>)
        and evaluate every non-directory file against the predicates passed on
        the command line.
    </p>

    <p><strong>Find Tool Syntax:</strong></p>

    <div class="code-block">
        &lt;find tool&gt; &lt;datadir&gt; -newer
        &lt;resultdir&gt;/timestampfile -size 3901c -name "*01*"
    </div>

    <p>
        A file matches if <strong>all</strong> of the following hold:
    </p>

    <ul>
        <li>
            <strong>Timestamp (<span class="code">-newer</span>)</strong>: its
            <span class="code">st_ctime</span> is greater than or equal to
            (<span class="code">&gt;=</span>) that of
            <span class="code">timestampfile</span> (note:
            <span class="code">st_ctime</span>, not
            <span class="code">st_mtime</span>).
        </li>
        <li>
            <strong>Size (<span class="code">-size 3901c</span>)</strong>: its
            file size is exactly <span class="code">3901</span> bytes.
        </li>
        <li>
            <strong>Name (<span class="code">-name "*01*"</span>)</strong>: its
            filename contains the substring <span class="code">01</span>.
        </li>
    </ul>

    <h4>Output &amp; Scoring</h4>

    <ul>
        <li>
            The tool must exit with status <span class="code">0</span>, find at
            least one matching file (<span class="code">found &gt; 0</span>),
            and emit
            <span class="code">MATCHED &lt;found&gt;/&lt;total_files&gt;</span>
            as its final line of stdout (where
            <span class="code">&lt;total_files&gt;</span> is the total number
            of non-directory files scanned across
            <span class="code">&lt;datadir&gt;</span>, excluding directories).
        </li>
        <li>
            Recording or printing the list of matched file paths is not
            required.
        </li>
        <li>
            The phase score contributes to the IO500 Metadata score and is
            computed as <span class="code">total_files / runtime / 1000</span>
            (kIOPS).
        </li>
    </ul>

    <h4>Rules</h4>

    <ul>
        <li>
            <strong>Equivalence</strong>: Any replacement for the bundled
            <a href="https://github.com/VI4IO/pfind" class="link">pfind</a>
            must follow the same general input and output behavior as
            <span class="code">pfind</span> (honoring the supplied CLI
            predicates rather than hardcoding benchmark-specific assumptions).
        </li>
        <li>
            <strong>Predicate-Invariant Performance</strong>: Changing the
            search parameters in the <span class="code">find</span> command
            must not materially change how the storage system or
            <span class="code">find</span> tool executes or performs on the
            benchmark. For example, modifying the query to search for files
            with a different filename or size, querying for some other file
            attribute, etc., must achieve essentially the same performance as
            the current search parameters. Performance must reflect general
            metadata search capability rather than special-casing IO500's
            specific predicate values or directory structure.
        </li>
        <li>
            <strong>Node/Process Count</strong>:
            <span class="code">find</span> is the only phase permitted to run
            on fewer client nodes or processes than the rest of the benchmark.
        </li>
        <li>
            <strong>No Workarounds</strong>: Benchmark-specific optimizations
            or shortcuts that do not improve general, real-world application
            performance are prohibited.
        </li>
        <li>
            <strong>Transparency</strong>: Source code (or a link to publicly
            available source code) and build/run documentation for any custom
            <span class="code">find</span> tool must be included with the
            submission and will be made public.
        </li>
    </ul>
    <p>
        External find tools are configured in the
        <span class="code">[find]</span> section of the
        <span class="code">.ini</span> file using
        <span class="code">external-script</span>,
        <span class="code">external-mpi-args</span>,
        <span class="code">external-extra-args</span>, and
        <span class="code">nproc</span>.
    </p>

    <p>
        See the <?php echo $this->Html->link(
            __('Submission Rules'),
            [
                'controller' => 'pages',
                'action' => 'display',
                'rules-submission',
            ],
            ['class' => 'link']
        ); ?> for the full set of IO500 submission requirements.
    </p>
</div>
